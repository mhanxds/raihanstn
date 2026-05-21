<?php
$depth = substr_count($_SERVER['PHP_SELF'], '/') - 2;
$rootPath = $depth > 0 ? str_repeat('../', $depth) : './';
$userName = $_SESSION['username'] ?? 'User';
$userInitial = strtoupper(substr($userName, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?? 'Perpustakaan' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $rootPath ?>assets/css/style.css">
    <script>
        if(localStorage.getItem('theme')==='dark') document.documentElement.setAttribute('data-theme','dark');
    </script>
</head>
<body>

<div class="dashboard-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar-panel">
        <div class="sidebar-inner">
            <div class="sidebar-brand">
                <span class="brand-mark brand-icon">
                    <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </span>
                <div class="brand-name">Perpustakaan</div>
            </div>

            <div class="sidebar-section-label">Overview</div>
            <div class="sidebar-links" style="margin-bottom:1rem;">
                <a href="<?= $rootPath ?>index.php" class="sidebar-link <?= (basename($_SERVER['PHP_SELF'])==='index.php' && strpos($_SERVER['PHP_SELF'],'/pages/')===false && strpos($_SERVER['PHP_SELF'],'/auth/')===false)?'active':'' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    Dashboard
                </a>
            </div>

            <div class="sidebar-section-label">Master Data</div>
            <div class="sidebar-links" style="margin-bottom:1rem;">
                <a href="<?= $rootPath ?>pages/member/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'],'/member/')!==false?'active':'' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Member
                </a>
                <a href="<?= $rootPath ?>pages/penulis/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'],'/penulis/')!==false?'active':'' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
                    Penulis
                </a>
                <a href="<?= $rootPath ?>pages/penerbit/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'],'/penerbit/')!==false?'active':'' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    Penerbit
                </a>
            </div>

            <div class="sidebar-section-label">Perpustakaan</div>
            <div class="sidebar-links" style="margin-bottom:1rem;">
                <a href="<?= $rootPath ?>pages/buku/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'],'/buku/')!==false?'active':'' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    Buku
                </a>
                <a href="<?= $rootPath ?>pages/loan/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'],'/loan/')!==false?'active':'' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    Peminjaman
                </a>
            </div>

            <div class="sidebar-section-label">Keuangan</div>
            <div class="sidebar-links" style="margin-bottom:1rem;">
                <a href="<?= $rootPath ?>pages/denda/index.php" class="sidebar-link <?= strpos($_SERVER['PHP_SELF'],'/denda/')!==false?'active':'' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><path d="M12 1v6m0 6v6"/><path d="M4.22 4.22l4.24 4.24m2.08 2.08l4.24 4.24M1 12h6m6 0h6"/><path d="M4.22 19.78l4.24-4.24m2.08-2.08l4.24-4.24"/></svg>
                    Kelola Denda
                </a>
            </div>

            <div class="sidebar-section-label">Akun</div>
            <div class="sidebar-links">
                <a href="<?= $rootPath ?>auth/logout.php" class="sidebar-link" style="color:#ef4444;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Logout
                </a>
            </div>
        </div>
    </aside>

    <!-- CONTENT -->
    <main class="dashboard-content">
