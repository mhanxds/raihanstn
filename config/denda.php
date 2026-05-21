<?php
/**
 * Denda Helper Functions
 */

function hitungDenda($conn, $tanggal_jatuh_tempo, $tarif_per_hari = 5000) {
    $hari_terlambat = max(0, (strtotime(date('Y-m-d')) - strtotime($tanggal_jatuh_tempo)) / 86400);
    return (int)($hari_terlambat * $tarif_per_hari);
}

function getDendaInfo($conn, $loan_id) {
    $stmt = $conn->prepare("
        SELECT f.*, l.member_id, l.tanggal_jatuh_tempo, l.tanggal_kembali, l.status
        FROM fines f
        LEFT JOIN loans l ON f.loan_id = l.id
        WHERE f.loan_id = ?
        LIMIT 1
    ");
    $stmt->bind_param("i", $loan_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getMemberDenda($conn, $member_id) {
    $stmt = $conn->prepare("
        SELECT 
            SUM(CASE WHEN status = 'belum_lunas' THEN jumlah_denda ELSE 0 END) as total_belum_lunas,
            SUM(CASE WHEN status = 'lunas' THEN jumlah_denda ELSE 0 END) as total_lunas,
            COUNT(CASE WHEN status = 'belum_lunas' THEN 1 END) as jumlah_belum_lunas
        FROM fines
        WHERE member_id = ?
    ");
    $stmt->bind_param("i", $member_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    return [
        'total_belum_lunas' => $result['total_belum_lunas'] ?? 0,
        'total_lunas' => $result['total_lunas'] ?? 0,
        'jumlah_belum_lunas' => $result['jumlah_belum_lunas'] ?? 0
    ];
}

function getNotifikasi($conn, $member_id, $limit = 10) {
    $stmt = $conn->prepare("
        SELECT * FROM notifications
        WHERE member_id = ?
        ORDER BY created_at DESC
        LIMIT ?
    ");
    $stmt->bind_param("ii", $member_id, $limit);
    $stmt->execute();
    return $stmt->get_result();
}

function tambahNotifikasi($conn, $member_id, $tipe, $pesan, $loan_id = null) {
    $stmt = $conn->prepare("
        INSERT INTO notifications (member_id, loan_id, tipe, pesan)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("iiss", $member_id, $loan_id, $tipe, $pesan);
    $stmt->execute();
    $stmt->close();
}

function hitungTerlambat($conn) {

    // ambil semua pinjaman yg masih dipinjam dan sudah lewat jatuh tempo
    $stmt = $conn->prepare("
        SELECT 
            l.id,
            l.member_id,
            l.tanggal_jatuh_tempo
        FROM loans l
        WHERE 
            l.status = 'dipinjam'
            AND l.tanggal_jatuh_tempo <= CURDATE()
    ");

    $stmt->execute();
    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()){

        // hitung hari terlambat
        $hari_terlambat = floor(
            (strtotime(date('Y-m-d')) - strtotime($row['tanggal_jatuh_tempo']))
            / 86400
        );

        // minimal 1 hari
        if($hari_terlambat < 1){
            $hari_terlambat = 1;
        }

        // hitung jumlah denda
        $jumlah_denda = $hari_terlambat * 5000;

        // cek apakah denda sudah ada
        $cek = $conn->prepare("
            SELECT id
            FROM fines
            WHERE loan_id = ?
        ");

        $cek->bind_param("i", $row['id']);
        $cek->execute();

        $cekResult = $cek->get_result();

        // kalau belum ada → insert
        if($cekResult->num_rows == 0){

            $insert = $conn->prepare("
                INSERT INTO fines (
                    loan_id,
                    member_id,
                    jumlah_denda,
                    hari_terlambat,
                    tanggal_dihitung,
                    status
                )
                VALUES (
                    ?, ?, ?, ?, CURDATE(), 'belum_lunas'
                )
            ");

            $insert->bind_param(
                "iiii",
                $row['id'],
                $row['member_id'],
                $jumlah_denda,
                $hari_terlambat
            );

            $insert->execute();
            $insert->close();

        } else {

            // kalau sudah ada → update biar dendanya ikut naik
            $dataFine = $cekResult->fetch_assoc();

            $update = $conn->prepare("
                UPDATE fines
                SET 
                    jumlah_denda = ?,
                    hari_terlambat = ?,
                    tanggal_dihitung = CURDATE()
                WHERE id = ?
            ");

            $update->bind_param(
                "iii",
                $jumlah_denda,
                $hari_terlambat,
                $dataFine['id']
            );

            $update->execute();
            $update->close();
        }

        $cek->close();
    }

    $stmt->close();
}

function getChartData($conn) {
    // Loans per month
    $loansPerMonth = [];
    $stmt = $conn->prepare("
        SELECT MONTH(tanggal_pinjam) as bulan, COUNT(*) as total
        FROM loans
        WHERE YEAR(tanggal_pinjam) = YEAR(NOW())
        GROUP BY MONTH(tanggal_pinjam)
        ORDER BY bulan
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $loansPerMonth[$bulan[$row['bulan']-1]] = $row['total'];
    }
    $stmt->close();
    
    // Top 5 books
    $topBooks = [];
    $stmt = $conn->prepare("
        SELECT b.judul, COUNT(ld.id) as total_pinjam
        FROM loan_details ld
        JOIN books b ON ld.book_id = b.id
        GROUP BY b.id
        ORDER BY total_pinjam DESC
        LIMIT 5
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $topBooks[] = $row;
    }
    $stmt->close();
    
    // Status loans
    $statusLoans = [];
    $stmt = $conn->prepare("
        SELECT status, COUNT(*) as total
        FROM loans
        GROUP BY status
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $statusLoans[$row['status']] = $row['total'];
    }
    $stmt->close();
    
    return [
        'loansPerMonth' => $loansPerMonth,
        'topBooks' => $topBooks,
        'statusLoans' => $statusLoans
    ];
}
