<?php
session_start(); include '../../config/koneksi.php'; include '../../config/denda.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}

$fine_id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("
    SELECT f.*, m.nama as member_nama, l.tanggal_jatuh_tempo
    FROM fines f
    JOIN members m ON f.member_id = m.id
    JOIN loans l ON f.loan_id = l.id
    WHERE f.id = ?
");
$stmt->bind_param("i", $fine_id);
$stmt->execute();
$fine = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$fine) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['bayar'])) {
    $jumlah_bayar = intval($_POST['jumlah_bayar'] ?? 0);
    
    if ($jumlah_bayar <= 0 || $jumlah_bayar > $fine['jumlah_denda']) {
        $error = "Jumlah pembayaran tidak valid!";
    } else {
        $status = $jumlah_bayar === $fine['jumlah_denda'] ? 'lunas' : 'belum_lunas';
        $stmt = $conn->prepare("
            UPDATE fines
            SET status = ?, tanggal_bayar = DATE(NOW())
            WHERE id = ?
        ");
        $stmt->bind_param("si", $status, $fine_id);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php?success=1");
            exit;
        } else {
            $error = "Gagal menyimpan: " . $stmt->error;
        }
        $stmt->close();
    }
}

$pageTitle = 'Pembayaran Denda | Perpustakaan';
include '../../layouts/header.php';
?>

<div class="glass-panel" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div>
        <span class="school-badge">Pembayaran</span>
        <h1 class="page-title">Bayar Denda</h1>
        <p class="muted-text" style="margin:0;">Proses pembayaran denda keterlambatan.</p>
    </div>
</div>

<?php if(isset($error)):?><script>document.addEventListener('DOMContentLoaded',function(){errorAlert('<?=addslashes($error)?>')});</script><?php endif;?>

<div class="glass-panel" style="margin-bottom:0;">
    <form method="POST">
        <div class="form-section">
            <div class="form-section-title">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                Data Member
            </div>
            <div class="form-group">
                <label class="form-label">Nama Member</label>
                <input type="text" class="form-input" value="<?=htmlspecialchars($fine['member_nama'])?>" disabled>
            </div>
        </div>

        <div class="form-section">
            <div class="form-section-title">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"/><path d="M12 1v6m0 6v6"/></svg>
                Rincian Denda
            </div>
            <div class="form-row form-row-2">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Hari Terlambat</label>
                    <input type="text" class="form-input" value="<?=$fine['hari_terlambat']?> hari" disabled>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Tarif Per Hari</label>
                    <input type="text" class="form-input" value="Rp 5.000" disabled>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Total Denda</label>
                <input type="text" class="form-input" value="Rp <?=number_format($fine['jumlah_denda'], 0, ',', '.')?>" disabled style="font-weight:700;font-size:1.1rem;color:var(--primary)">
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah Pembayaran <span style="color:#ef4444;">*</span></label>
                <input type="number" name="jumlah_bayar" class="form-input" placeholder="Masukkan jumlah pembayaran" min="1" max="<?=$fine['jumlah_denda']?>" required>
                <small class="form-hint">Max: Rp <?=number_format($fine['jumlah_denda'], 0, ',', '.')?></small>
            </div>
        </div>

        <div style="display:flex;gap:0.75rem;margin-top:1rem;">
            <button type="submit" name="bayar" class="btn-school">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                Konfirmasi Pembayaran
            </button>
            <a href="index.php" class="btn-secondary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                Kembali
            </a>
        </div>
    </form>
</div>

<?php include '../../layouts/footer.php';?>
