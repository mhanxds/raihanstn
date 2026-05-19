<?php
session_start(); include 'config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: auth/login.php");exit;}
$pageTitle='Dashboard - E-Perpus'; include 'layouts/header.php';
$memberAktif=$conn->query("SELECT COUNT(*) as total FROM members")->fetch_assoc()['total'];
$totalBuku=$conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$sedangDipinjam=$conn->query("SELECT COUNT(*) as total FROM loans WHERE status='dipinjam'")->fetch_assoc()['total'];
$totalPenulis=$conn->query("SELECT COUNT(*) as total FROM authors")->fetch_assoc()['total'];
?>
<div class="glass-panel"><span class="school-badge">Overview</span><h1 class="page-title">Dashboard</h1><p class="muted-text" style="margin:0">Kelola perpustakaan dengan mudah dan efisien.</p></div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:0.75rem;margin-bottom:1rem">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,0.08)"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
        <p class="stat-label">Total Anggota</p><div class="stat-number"><?=$memberAktif?></div><small class="stat-note">Anggota terdaftar</small>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,0.08)"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></div>
        <p class="stat-label">Total Buku</p><div class="stat-number"><?=$totalBuku?></div><small class="stat-note">Koleksi perpustakaan</small>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,0.08)"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <p class="stat-label">Sedang Dipinjam</p><div class="stat-number"><?=$sedangDipinjam?></div><small class="stat-note">Peminjaman aktif</small>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,0.08)"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg></div>
        <p class="stat-label">Total Penulis</p><div class="stat-number"><?=$totalPenulis?></div><small class="stat-note">Penulis terdaftar</small>
    </div>
</div>

<div class="glass-panel"><h3 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:0.95rem;margin:0 0 0.7rem">Akses Cepat</h3>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:0.6rem">
    <a href="pages/member/index.php" class="quick-link"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg><span>Kelola Member</span></a>
    <a href="pages/buku/index.php" class="quick-link"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg><span>Kelola Buku</span></a>
    <a href="pages/loan/index.php" class="quick-link"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg><span>Kelola Peminjaman</span></a>
</div></div>
<?php include 'layouts/footer.php';?>