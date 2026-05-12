<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$data = $conn->query("SELECT * FROM members");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Data Member | Perpus Smaknis</title>
</head>
<body>
    <div class="dashboard-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar-panel">
        <div>

            <div class="sidebar-brand mb-4">
                <span class="brand-mark brand-mark-sm brand-icon">
                    <svg viewBox="0 0 24 24">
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
                <a href="../index.php" class="sidebar-link">Dashboard</a>
                <a href="../member/index.php" class="sidebar-link  active">Member</a>
                <a href="../buku/index.php" class="sidebar-link">Buku</a>
                <a href="../loan/index.php" class="sidebar-link">Peminjaman</a>
            </div>

        </div>

        <a href="../auth/logout.php" class="sidebar-logout">Logout</a>
    </aside>

    <!-- CONTENT -->
    <main class="dashboard-content">

        <!-- HEADER -->
        <div class="glass-panel rounded-4 p-4 mb-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <span class="school-badge mb-2">Member</span>
                    <h1 class="page-title mb-1">Data Member</h1>
                    <p class="muted-text mb-0">Kelola seluruh data Member perpustakaan.</p>
                </div>

                <a href="create.php" class="btn btn-school text-white">
                    + Tambah Member
                </a>

            </div>

        </div>

        <!-- TABLE -->
        <div class="glass-panel rounded-4 p-4">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Tgl dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $no = 1;
                    while($row = $data->fetch_assoc()) :
                    ?>

                        <tr>
                            <td><strong><?= $no++ ?></strong></td>
                            <td class="table-truncate"><?= $row['nama'] ?></td>
                            <td class="table-truncate"><?= $row['alamat'] ?></td>
                            <td><?= $row['no_hp'] ?></td>
                            <td><?= $row['created_at'] ?></td>

                            <!-- AKSI -->
                            <td class="d-flex gap-2">

                                <!-- EDIT -->
                                <a href="update.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-school text-white btn-sm"
                                   style="border-radius: 8px; padding: 8px 10px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;"
                                   title="Edit">
                                   <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                       <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                   </svg>
                                </a>

                                <!-- HAPUS -->
                                <a href="#" 
                                   class="btn btn-danger btn-sm"
                                   style="border-radius: 8px; padding: 8px 10px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;"
                                   title="Hapus"
                                   onclick="showConfirmDialog('Yakin ingin menghapus Member ini?', function() { window.location.href = 'delete.php?id=<?= $row['id'] ?>'; }); return false;">
                                   <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                       <polyline points="3 6 5 6 21 6"></polyline>
                                       <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                       <line x1="10" y1="11" x2="10" y2="17"></line>
                                       <line x1="14" y1="11" x2="14" y2="17"></line>
                                   </svg>
                                </a>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

<!-- Confirmation Modal -->
<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-modal">
        <h3 class="confirm-title">Konfirmasi</h3>
        <p class="confirm-message" id="confirmMessage"></p>
        <div class="confirm-actions">
            <button class="btn btn-cancel" onclick="closeConfirmDialog()">Batal</button>
            <button class="btn btn-confirm" id="confirmBtn" onclick="confirmAction()">Ya, Hapus</button>
        </div>
    </div>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>