<?php
session_start();
include '../../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT id, nama, alamat, no_hp FROM members WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) { header("Location: index.php"); exit; }

if (isset($_POST['submit'])) {
    $nama   = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_hp  = trim($_POST['no_hp'] ?? '');

    if (empty($nama)) {
        $error = "Nama member harus diisi!";
    } else {
        $stmt = $conn->prepare("UPDATE members SET nama=?, alamat=?, no_hp=? WHERE id=?");
        $stmt->bind_param("sssi", $nama, $alamat, $no_hp, $id);
        if ($stmt->execute()) {
            header("Location: index.php?success=1");
            exit;
        } else {
            $error = "Gagal update member: " . $stmt->error;
        }
        $stmt->close();
    }
}

$pageTitle = "Edit Member | Perpus Smaknis";
include '../../layouts/header.php';
?>

<!-- Page Header -->
<div class="glass-panel">
    <span class="school-badge">Member</span>
    <h1 class="page-title">Edit Member</h1>
    <p class="muted-text" style="margin:0;">Ubah data anggota perpustakaan.</p>
</div>

<?php if (isset($error)): ?>
<script>document.addEventListener('DOMContentLoaded',function(){ errorAlert('<?= addslashes($error) ?>'); });</script>
<?php endif; ?>

<!-- Form -->
<div class="glass-panel" style="margin-bottom:0;">
    <form method="POST">

        <div class="form-group">
            <label class="form-label">Nama Member <span style="color:#ef4444;">*</span></label>
            <input type="text" name="nama" class="form-input"
                   value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <input type="text" name="alamat" class="form-input"
                   value="<?= htmlspecialchars($data['alamat']) ?>">
        </div>

        <div class="form-group">
            <label class="form-label">Nomor Handphone</label>
            <input type="text" name="no_hp" class="form-input"
                   value="<?= htmlspecialchars($data['no_hp']) ?>">
        </div>

        <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
            <button type="submit" name="submit" class="btn-school">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                Update
            </button>
            <a href="index.php" class="btn-secondary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                Kembali
            </a>
        </div>

    </form>
</div>

<?php include '../../layouts/footer.php'; ?>
