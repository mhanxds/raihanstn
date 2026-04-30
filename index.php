<?php
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

// hitung data
$memberAktif = $conn->query("SELECT COUNT(*) as total FROM members WHERE status='aktif'")->fetch_assoc()['total'];
$totalBuku = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$totalPinjam = $conn->query("SELECT COUNT(*) as total FROM loans WHERE status='dipinjam'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS sendiri -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Dashboard Perpustakaan</span>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <div class="row">

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5>Member Aktif</h5>
                    <h2><?= $memberAktif ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5>Total Buku</h5>
                    <h2><?= $totalBuku ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5>Dipinjam</h5>
                    <h2><?= $totalPinjam ?></h2>
                </div>
            </div>
        </div>

    </div>

    <hr>

    <div class="row text-center">
        <div class="col-md-4">
            <a href="member/index.php" class="btn btn-outline-dark w-100">Kelola Member</a>
        </div>
        <div class="col-md-4">
            <a href="buku/index.php" class="btn btn-outline-dark w-100">Kelola Buku</a>
        </div>
        <div class="col-md-4">
            <a href="loan/index.php" class="btn btn-outline-dark w-100">Kelola Peminjaman</a>
        </div>
    </div>

</div>

<script src="assets/js/script.js"></script>
</body>
</html>