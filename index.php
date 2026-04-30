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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Perpus Smaknis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard-shell">
    <aside class="sidebar-panel">
        <div>
            <div class="sidebar-brand mb-4">
                <span class="brand-mark brand-mark-sm brand-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" role="img" aria-label="Buku">
                        <path d="M5 4.5C5 3.12 6.12 2 7.5 2H20v16H7.5C6.12 18 5 19.12 5 20.5V4.5Z"></path>
                        <path d="M7.5 18H20"></path>
                        <path d="M7.5 4H18v12H7.5"></path>
                    </svg>
                </span>
                <div>
                    <div class="brand-title h5 mb-0">Perpus Smaknis</div>
                    <small class="muted-text">Sistem perpustakaan</small>
                </div>
            </div>

            <div class="sidebar-section-label">Menu</div>
            <div class="sidebar-links">
                <a href="index.php" class="sidebar-link active">Home</a>
                <a href="member/index.php" class="sidebar-link">Member</a>
                <a href="buku/index.php" class="sidebar-link">Buku</a>
                <a href="loan/index.php" class="sidebar-link">Peminjaman</a>
            </div>
        </div>

        <a href="auth/logout.php" class="sidebar-logout">Logout</a>
    </aside>

    <main class="dashboard-content">
        <div class="glass-panel rounded-4 p-4 p-lg-4 mb-4">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <span class="school-badge mb-3">Dashboard</span>
                    <h1 class="display-title h2 mb-2">Perpus Smaknis</h1>
                    <p class="muted-text mb-0">Pantau data inti dari satu halaman.</p>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card neutral-card p-3 p-lg-4">
                    <p class="mb-1 stat-label">Anggota</p>
                    <h2 class="display-title mb-0"><?= $memberAktif ?></h2>
                    <small class="stat-note">Jumlah anggota</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card neutral-card p-3 p-lg-4">
                    <p class="mb-1 stat-label">Buku</p>
                    <h2 class="display-title mb-0"><?= $totalBuku ?></h2>
                    <small class="stat-note">Total koleksi</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card neutral-card p-3 p-lg-4">
                    <p class="mb-1 stat-label">Dipinjam</p>
                    <h2 class="display-title mb-0"><?= $totalPinjam ?></h2>
                    <small class="stat-note">Jumlah pinjaman</small>
                </div>
            </div>
        </div>

        <div class="glass-panel rounded-4 p-4 p-lg-4">
            <span class="school-badge mb-3">Catatan</span>
            <h3 class="page-title mb-1">Akses utama</h3>
            <p class="muted-text mb-4">Gunakan sidebar untuk berpindah antar modul.</p>

            <div class="row g-3">
                <div class="col-md-4">
                    <a href="member/index.php" class="feature-link simple-link">
                        <div>
                            <div class="fw-bold mb-1">Kelola Anggota</div>
                        </div>
                        <span class="link-arrow">Buka</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="buku/index.php" class="feature-link simple-link">
                        <div>
                            <div class="fw-bold mb-1">Kelola Buku</div>
                        </div>
                        <span class="link-arrow">Buka</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="loan/index.php" class="feature-link simple-link">
                        <div>
                            <div class="fw-bold mb-1">Kelola Peminjaman</div>
                        </div>
                        <span class="link-arrow">Buka</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>