<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Ambil data peminjaman
$stmt = $conn->prepare("
    SELECT l.id, l.status, ld.book_id, ld.jumlah 
    FROM loans l 
    JOIN loan_details ld ON l.id = ld.loan_id 
    WHERE l.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$loan = $result->fetch_assoc();
$stmt->close();

if (!$loan) {
    header("Location: index.php");
    exit;
}

// Hanya bisa kembali jika status masih dipinjam
if ($loan['status'] != 'dipinjam') {
    header("Location: index.php?error=invalid_status");
    exit;
}

// Update status menjadi kembali dan set tanggal_kembali
$tanggal_kembali = date('Y-m-d');
$stmt = $conn->prepare("UPDATE loans SET status = 'kembali', tanggal_kembali = ? WHERE id = ?");
$stmt->bind_param("si", $tanggal_kembali, $id);
$stmt->execute();
$stmt->close();

// Kembalikan stok buku
$stmt = $conn->prepare("UPDATE books SET stok = stok + ? WHERE id = ?");
$stmt->bind_param("ii", $loan['jumlah'], $loan['book_id']);
$stmt->execute();
$stmt->close();

header("Location: index.php?returned=1");
exit;
?>
