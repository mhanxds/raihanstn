<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$pageTitle = 'Data Member | Perpus Smaknis';
include '../layouts/header.php';

$data = $conn->query("SELECT * FROM members");
$success = isset($_GET['success']) && $_GET['success'] == 1 ? true : false;
?>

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

<?php
if($success): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        successAlert('Member berhasil disimpan!');
    });
</script>
<?php endif;

include '../layouts/footer.php';
?>