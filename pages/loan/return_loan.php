<?php
session_start();
include '../../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: ../../auth/login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if($id <= 0){
    header("Location: index.php");
    exit;
}

// =========================
// AMBIL DATA PINJAMAN
// =========================
$stmt = $conn->prepare("
    SELECT 
        id,
        member_id,
        status,
        tanggal_jatuh_tempo
    FROM loans
    WHERE id=?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$loan = $stmt->get_result()->fetch_assoc();

$stmt->close();

if(!$loan || $loan['status'] != 'dipinjam'){
    header("Location: index.php");
    exit;
}

$conn->begin_transaction();

try{

    $tanggal_kembali = date('Y-m-d');

    // =========================
    // UPDATE STATUS PINJAMAN
    // =========================
    $stmt = $conn->prepare("
        UPDATE loans
        SET 
            status='kembali',
            tanggal_kembali=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "si",
        $tanggal_kembali,
        $id
    );

    $stmt->execute();
    $stmt->close();

    // =========================
    // KEMBALIKAN STOK BUKU
    // =========================
    $details = $conn->query("
        SELECT 
            book_id,
            jumlah
        FROM loan_details
        WHERE loan_id=$id
    ");

    while($d = $details->fetch_assoc()){

        $stmt = $conn->prepare("
            UPDATE books
            SET stok = stok + ?
            WHERE id=?
        ");

        $stmt->bind_param(
            "ii",
            $d['jumlah'],
            $d['book_id']
        );

        $stmt->execute();
        $stmt->close();
    }

    // =========================
    // HITUNG KETERLAMBATAN
    // =========================
    $tgl_jatuh_tempo = new DateTime($loan['tanggal_jatuh_tempo']);
    $tgl_kembali     = new DateTime($tanggal_kembali);

    if($tanggal_kembali > $loan['tanggal_jatuh_tempo']){

        $hari_terlambat = $tgl_jatuh_tempo
            ->diff($tgl_kembali)
            ->days;

        // Rp 5000 / hari
        $jumlah_denda = $hari_terlambat * 5000;

        // =========================
        // CEK AGAR TIDAK DOBEL
        // =========================
        $cekFine = $conn->query("
            SELECT id
            FROM fines
            WHERE loan_id=$id
        ");

        if($cekFine->num_rows == 0){

            // =========================
            // INSERT DENDA
            // =========================
            $stmt = $conn->prepare("
                INSERT INTO fines
                (
                    loan_id,
                    member_id,
                    jumlah_denda,
                    hari_terlambat,
                    tanggal_dihitung,
                    status
                )
                VALUES
                (?, ?, ?, ?, CURDATE(), 'belum_lunas')
            ");

            $stmt->bind_param(
                "iiii",
                $id,
                $loan['member_id'],
                $jumlah_denda,
                $hari_terlambat
            );

            $stmt->execute();
            $stmt->close();
        }
    }

    $conn->commit();

}catch(Exception $e){

    $conn->rollback();

    die("ERROR: " . $e->getMessage());
}

header("Location: index.php?returned=1");
exit;
?>