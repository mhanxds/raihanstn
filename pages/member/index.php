<?php
session_start();
include '../../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$pageTitle = 'Data Member | Perpus Smaknis';
include '../../layouts/header.php';

$data    = $conn->query("SELECT * FROM members ORDER BY id DESC");
$success = isset($_GET['success']) && $_GET['success'] == 1;
?>

<!-- Page Header -->
<div class="glass-panel" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <span class="school-badge">Anggota</span>
        <h1 class="page-title">Data Member</h1>
        <p class="muted-text" style="margin:0;">Kelola seluruh data anggota perpustakaan.</p>
    </div>
    <a href="create.php" class="btn-school">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Member
    </a>
</div>

<!-- Table -->
<div class="glass-panel" style="margin-bottom:0;">
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Tgl Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
                <tr>
                    <td><strong><?= $no++ ?></strong></td>
                    <td class="table-truncate"><?= htmlspecialchars($row['nama']) ?></td>
                    <td class="table-truncate"><?= htmlspecialchars($row['alamat']) ?></td>
                    <td><?= htmlspecialchars($row['no_hp']) ?></td>
                    <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                    <td>
                        <div class="actions-row">
                            <a href="update.php?id=<?= $row['id'] ?>" class="btn-icon btn-icon-blue" title="Edit">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
                            </a>
                            <a href="#" class="btn-icon btn-icon-red" title="Hapus"
                               onclick="showConfirmDialog('Yakin ingin menghapus member ini?', function(){ window.location.href='delete.php?id=<?= $row['id'] ?>'; }); return false;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($success): ?>
<script>document.addEventListener('DOMContentLoaded',function(){ successAlert('Member berhasil disimpan!'); });</script>
<?php endif; ?>

<?php include '../../layouts/footer.php'; ?>