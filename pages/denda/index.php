<?php
session_start();

include '../../config/koneksi.php';
include '../../config/denda.php';

hitungTerlambat($conn);

// =========================
// AUTO HITUNG DENDA
// =========================
hitungTerlambat($conn);

if(!isset($_SESSION['login'])){
    header("Location: ../../auth/login.php");
    exit;
}

$pageTitle='Kelola Denda | Perpustakaan';
include '../../layouts/header.php';

$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

$query = "
SELECT 
    f.*, 
    m.nama as member_nama, 
    l.tanggal_jatuh_tempo, 
    l.tanggal_kembali 
FROM fines f
LEFT JOIN members m ON f.member_id = m.id
LEFT JOIN loans l ON f.loan_id = l.id
WHERE 1=1
";

$params = [];
$types = '';

if ($search !== '') {
    $query .= " AND m.nama LIKE ?";
    $params[] = "%$search%";
    $types .= 's';
}

if ($status_filter !== '') {
    $query .= " AND f.status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

$query .= " ORDER BY f.created_at DESC";

$stmt = $conn->prepare($query);

if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();

$fines = $stmt->get_result();

$success = isset($_GET['success']) && $_GET['success'] == 1;
?>

<div class="glass-panel" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <span class="school-badge">Manajemen</span>
        <h1 class="page-title">Kelola Denda</h1>
        <p class="muted-text" style="margin:0;">
            Kelola denda peminjaman terlambat.
        </p>
    </div>
</div>

<!-- FILTER -->
<div class="glass-panel" style="margin-bottom:0;">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1rem;">

        <form method="GET" style="display:flex;gap:0.5rem;flex-wrap:wrap;flex:1;align-items:center;">

            <input
                type="text"
                name="search"
                class="form-input"
                placeholder="Cari nama member..."
                value="<?=htmlspecialchars($search)?>"
                style="max-width:220px;padding:0.4rem 0.75rem;"
            >

            <select
                name="status"
                class="form-select"
                style="max-width:150px;padding:0.4rem 0.75rem;"
            >
                <option value="">-- Semua Status --</option>

                <option value="belum_lunas"
                    <?=$status_filter==='belum_lunas'?'selected':''?>>
                    Belum Lunas
                </option>

                <option value="lunas"
                    <?=$status_filter==='lunas'?'selected':''?>>
                    Lunas
                </option>
            </select>

            <button
                type="submit"
                class="btn-school"
                style="padding:0.4rem 0.75rem;flex-shrink:0;"
            >
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                Cari
            </button>

        </form>
    </div>

    <div class="table-wrapper">

        <table class="data-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Member</th>
                    <th>Hari Terlambat</th>
                    <th>Jumlah Denda</th>
                    <th>Status</th>
                    <th>Tgl Dihitung</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php if($fines->num_rows > 0): ?>

                <?php $no = 1; ?>

                <?php while ($row = $fines->fetch_assoc()): ?>

                <tr>

                    <td>
                        <strong><?= $no++ ?></strong>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['member_nama'] ?? '-') ?>
                    </td>

                    <td>
                        <span class="badge badge-warning">
                            <?= $row['hari_terlambat'] ?> hari
                        </span>
                    </td>

                    <td style="font-weight:700">
                        Rp <?= number_format($row['jumlah_denda'], 0, ',', '.') ?>
                    </td>

                    <td>
                        <span class="badge <?=$row['status']==='lunas'?'badge-success':'badge-warning'?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>

                    <td>
                        <?= date('d M Y', strtotime($row['tanggal_dihitung'])) ?>
                    </td>

                    <td>

                        <div class="actions-row">

                            <?php if($row['status'] === 'belum_lunas'): ?>

                            <a
                                href="bayar.php?id=<?= $row['id'] ?>"
                                class="btn-icon btn-icon-green"
                                title="Bayar Denda"
                            >
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                </svg>
                            </a>

                            <?php endif; ?>

                            <a
                                href="#"
                                class="btn-icon btn-icon-red"
                                title="Hapus"
                                onclick="showConfirmDialog(
                                    'Yakin hapus denda ini?',
                                    function(){
                                        window.location.href='hapus.php?id=<?= $row['id'] ?>';
                                    }
                                ); return false;"
                            >
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                </svg>
                            </a>

                        </div>

                    </td>

                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" style="text-align:center;padding:2rem;">
                        Belum ada data denda
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php if($success): ?>

<script>
document.addEventListener('DOMContentLoaded',function(){
    successAlert('Denda berhasil diperbarui!')
});
</script>

<?php endif; ?>

<?php include '../../layouts/footer.php'; ?>