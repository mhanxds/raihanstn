<?php
session_start(); include 'config/koneksi.php'; include 'config/denda.php';
if(!isset($_SESSION['login'])){header("Location: auth/login.php");exit;}
$pageTitle='Dashboard - Perpustakaan'; include 'layouts/header.php';

// Hitung terlambat dan generate fines
hitungTerlambat($conn);

$memberAktif=$conn->query("SELECT COUNT(*) as total FROM members")->fetch_assoc()['total'];
$totalBuku=$conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$sedangDipinjam=$conn->query("SELECT COUNT(*) as total FROM loans WHERE status='dipinjam'")->fetch_assoc()['total'];
$totalPenulis=$conn->query("SELECT COUNT(*) as total FROM authors")->fetch_assoc()['total'];
$terlambat=$conn->query("SELECT COUNT(*) as total FROM loans WHERE status='dipinjam' AND tanggal_jatuh_tempo < DATE(NOW())")->fetch_assoc()['total'];
$totalDenda=$conn->query("SELECT SUM(jumlah_denda) as total FROM fines WHERE status='belum_lunas'")->fetch_assoc()['total']??0;

$chartData = getChartData($conn);
?>
<div class="glass-panel"><span class="school-badge">Overview</span><h1 class="page-title">Dashboard</h1><p class="muted-text" style="margin:0">Kelola perpustakaan dengan mudah dan efisien.</p></div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:0.75rem;margin-bottom:1rem">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(26,26,26,0.08)"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#1a1a1a" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
        <p class="stat-label">Total Anggota</p><div class="stat-number"><?=$memberAktif?></div><small class="stat-note">Anggota terdaftar</small>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(26,26,26,0.08)"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#1a1a1a" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></div>
        <p class="stat-label">Total Buku</p><div class="stat-number"><?=$totalBuku?></div><small class="stat-note">Koleksi perpustakaan</small>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,0.08)"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <p class="stat-label">Sedang Dipinjam</p><div class="stat-number"><?=$sedangDipinjam?></div><small class="stat-note">Peminjaman aktif</small>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(26,26,26,0.08)"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#1a1a1a" stroke-width="2"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg></div>
        <p class="stat-label">Total Penulis</p><div class="stat-number"><?=$totalPenulis?></div><small class="stat-note">Penulis terdaftar</small>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(239,68,68,0.08)"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg></div>
        <p class="stat-label">Terlambat</p><div class="stat-number"><?=$terlambat?></div><small class="stat-note">Peminjaman terlambat</small>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(234,179,8,0.08)"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2"><circle cx="12" cy="12" r="1"/><path d="M12 1v6m0 6v6"/><path d="M4.22 4.22l4.24 4.24m2.08 2.08l4.24 4.24M1 12h6m6 0h6"/><path d="M4.22 19.78l4.24-4.24m2.08-2.08l4.24-4.24"/></svg></div>
        <p class="stat-label">Denda Belum Lunas</p><div class="stat-number">Rp <?=number_format($totalDenda, 0, ',', '.')?></div><small class="stat-note">Total denda</small>
    </div>
</div>

<div class="glass-panel"><h3 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:0.95rem;margin:0 0 0.7rem">Akses Cepat</h3>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:0.6rem">
    <a href="pages/member/index.php" class="quick-link"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg><span>Kelola Member</span></a>
    <a href="pages/buku/index.php" class="quick-link"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg><span>Kelola Buku</span></a>
    <a href="pages/loan/index.php" class="quick-link"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg><span>Kelola Peminjaman</span></a>
    <a href="pages/denda/index.php" class="quick-link"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><circle cx="12" cy="12" r="1"/><path d="M12 1v6m0 6v6"/></svg><span>Kelola Denda</span></a>
</div></div>

<!-- Charts Section -->
<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:0.75rem;margin-bottom:1rem">
    <div class="glass-panel" style="margin-bottom:0;padding:1rem;">
        <h3 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:0.85rem;margin:0 0 0.5rem">Peminjaman Per Bulan</h3>
        <div style="position:relative;height:200px;">
            <canvas id="loansChart"></canvas>
        </div>
    </div>
    <div class="glass-panel" style="margin-bottom:0;padding:1rem;">
        <h3 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:0.85rem;margin:0 0 0.5rem">Status Peminjaman</h3>
        <div style="position:relative;height:200px;display:flex;justify-content:center;align-items:center;">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
</div>

<div class="glass-panel" style="margin-bottom:0;padding:1rem;">
    <h3 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:0.85rem;margin:0 0 0.5rem">Top 5 Buku Paling Dipinjam</h3>
    <div style="position:relative;height:180px;">
        <canvas id="topBooksChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Dark mode colors
const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
const textColor = isDark ? '#e2e8f0' : '#1e293b';
const gridColor = isDark ? '#333333' : '#e2e8f0';
const primaryColor = '#1a1a1a';
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            labels: { color: textColor, font: { family: "'Inter', sans-serif", size: 11 } },
            display: true,
            position: 'bottom'
        }
    },
    scales: {
        y: {
            ticks: { color: textColor, font: { size: 10 } },
            grid: { color: gridColor }
        },
        x: {
            ticks: { color: textColor, font: { size: 10 } },
            grid: { color: gridColor }
        }
    }
};

// Loans per month
new Chart(document.getElementById('loansChart'), {
    type: 'line',
    data: {
        labels: <?=json_encode(array_keys($chartData['loansPerMonth']))?>,
        datasets: [{
            label: 'Peminjaman',
            data: <?=json_encode(array_values($chartData['loansPerMonth']))?>,
            borderColor: primaryColor,
            backgroundColor: 'rgba(26, 26, 26, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: { ...chartOptions, plugins: { ...chartOptions.plugins, filler: { propagate: true } } }
});

// Status loans
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Dipinjam', 'Kembali'],
        datasets: [{
            data: [
                <?=$chartData['statusLoans']['dipinjam']??0?>,
                <?=$chartData['statusLoans']['kembali']??0?>
            ],
            backgroundColor: ['#f59e0b', '#10b981'],
            borderColor: isDark ? '#0f0f0f' : '#fff'
        }]
    },
    options: chartOptions
});

// Top books
new Chart(document.getElementById('topBooksChart'), {
    type: 'bar',
    data: {
        labels: <?=json_encode(array_column($chartData['topBooks'], 'judul'))?>,
        datasets: [{
            label: 'Total Peminjaman',
            data: <?=json_encode(array_column($chartData['topBooks'], 'total_pinjam'))?>,
            backgroundColor: primaryColor,
            borderRadius: 6
        }]
    },
    options: chartOptions
});
</script>
<?php include 'layouts/footer.php';?>