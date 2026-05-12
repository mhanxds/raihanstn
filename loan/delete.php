<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $loan_id = intval($_GET['id']);

    // Ambil data loan_details dan status
    $stmt_get = $conn->prepare("
        SELECT l.status, ld.book_id, ld.jumlah 
        FROM loans l
        JOIN loan_details ld ON l.id = ld.loan_id
        WHERE l.id = ?
    ");
    $stmt_get->bind_param("i", $loan_id);
    $stmt_get->execute();
    $result = $stmt_get->get_result();
    $loan_data = $result->fetch_assoc();
    $stmt_get->close();

    if ($loan_data) {
        // Start transaction
        $conn->begin_transaction();

        try {
            // Hapus loan_details
            $stmt_del_detail = $conn->prepare("DELETE FROM loan_details WHERE loan_id = ?");
            $stmt_del_detail->bind_param("i", $loan_id);
            $stmt_del_detail->execute();
            $stmt_del_detail->close();

            // Hapus loan
            $stmt_del_loan = $conn->prepare("DELETE FROM loans WHERE id = ?");
            $stmt_del_loan->bind_param("i", $loan_id);
            $stmt_del_loan->execute();
            $stmt_del_loan->close();

            // Kembalikan stok jika status masih dipinjam
            if ($loan_data['status'] == 'dipinjam') {
                $stmt_stok = $conn->prepare("UPDATE books SET stok = stok + ? WHERE id = ?");
                $stmt_stok->bind_param("ii", $loan_data['jumlah'], $loan_data['book_id']);
                $stmt_stok->execute();
                $stmt_stok->close();
            }

            $conn->commit();
            header("Location: index.php");
            exit;

        } catch (Exception $e) {
            $conn->rollback();
            echo "<div style='padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; border-radius: 5px;'>";
            echo "<strong>✗ Error:</strong> Gagal menghapus peminjaman: " . $e->getMessage();
            echo "</div>";
        }
    } else {
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
