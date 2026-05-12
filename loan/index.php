<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Query untuk ambil data peminjaman dengan join
$query = "
    SELECT 
        l.id,
        m.nama as member_nama,
        u.nama as petugas_nama,
        b.judul as buku_judul,
        c.nama as kategori,
        ld.jumlah,
        l.tanggal_pinjam,
        l.tanggal_jatuh_tempo,
        l.tanggal_kembali,
        l.status
    FROM loans l
    JOIN members m ON l.member_id = m.id
    JOIN users u ON l.user_id = u.id
    JOIN loan_details ld ON l.id = ld.loan_id
    JOIN books b ON ld.book_id = b.id
    LEFT JOIN categories c ON b.category_id = c.id
    ORDER BY l.tanggal_pinjam DESC
";

$data = $conn->query($query);
if (!$data) {
    die("Error loading data: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Data Peminjaman | Perpus Smaknis</title>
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
                <a href="../member/index.php" class="sidebar-link">Member</a>
                <a href="../buku/index.php" class="sidebar-link">Buku</a>
                <a href="../loan/index.php" class="sidebar-link active">Peminjaman</a>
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
                    <span class="school-badge mb-2">Peminjaman</span>
                    <h1 class="page-title mb-1">Data Peminjaman</h1>
                    <p class="muted-text mb-0">Kelola seluruh data peminjaman buku.</p>
                </div>

                <a href="create.php" class="btn btn-school text-white">
                    + Tambah Peminjaman
                </a>

            </div>

        </div>

        <!-- TABLE -->
        <div class="glass-panel rounded-4 p-4">

            <?php if(isset($_GET['returned']) && $_GET['returned'] == 1): ?>
                <div class='alert alert-success border-0 mb-3'>✓ Buku berhasil dikembalikan!</div>
            <?php endif; ?>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Member</th>
                            <th>Buku</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $no = 1;
                    while($row = $data->fetch_assoc()) :
                        $status_badge = $row['status'] == 'dipinjam' ? 
                            '<span class="badge bg-warning text-dark">Dipinjam</span>' : 
                            '<span class="badge bg-success">Kembali</span>';
                    ?>

                        <tr>
                            <td><strong><?= $no++ ?></strong></td>
                            <td class="table-truncate"><?= htmlspecialchars($row['member_nama']) ?></td>
                            <td class="table-truncate"><?= htmlspecialchars($row['buku_judul']) ?></td>
                            <td>
                                <?php if($row['kategori']): ?>
                                    <span class="badge bg-info"><?= htmlspecialchars($row['kategori']) ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tanpa Kategori</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $row['jumlah'] ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])) ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_jatuh_tempo'])) ?></td>
                            <td><?= $status_badge ?></td>

                            <!-- AKSI -->
                            <td class="d-flex gap-2">

                                <!-- KEMBALI (hanya muncul jika status dipinjam) -->
                                <?php if($row['status'] == 'dipinjam'): ?>
                                <a href="#" 
                                   class="btn bg-success text-white btn-sm"
                                   style="border-radius: 8px; padding: 8px 10px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;"
                                   title="Kembalikan Buku"
                                   onclick="showConfirmDialog('Yakin buku ini dikembalikan?', function() { window.location.href = 'return_loan.php?id=<?= $row['id'] ?>'; }); return false;">
                                   <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                       <path d="M3 7v6h6"></path>
                                       <path d="M21 17a9 9 0 00-9-9 9 9 0 00-6 2.3L3 13"></path>
                                   </svg>
                                </a>
                                <?php endif; ?>

                                <!-- HAPUS -->
                                <a href="#" 
                                   class="btn btn-danger btn-sm"
                                   style="border-radius: 8px; padding: 8px 10px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;"
                                   title="Hapus"
                                   onclick="showConfirmDialog('Yakin ingin menghapus peminjaman ini?', function() { window.location.href = 'delete.php?id=<?= $row['id'] ?>'; }); return false;">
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
            <button class="btn btn-confirm" id="confirmBtn" onclick="confirmAction()">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
