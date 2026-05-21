<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}
$loan_id=intval($_GET['id']??0);
$loan=$conn->query("SELECT l.*,m.nama as member_nama FROM loans l JOIN members m ON l.member_id=m.id WHERE l.id=$loan_id")->fetch_assoc();
if(!$loan){header("Location: index.php");exit;}
$details=$conn->query("SELECT ld.*,b.judul FROM loan_details ld JOIN books b ON ld.book_id=b.id WHERE ld.loan_id=$loan_id");

if(isset($_POST['submit'])){
    $tanggal_jatuh_tempo=trim($_POST['tanggal_jatuh_tempo']??'');
    $status=trim($_POST['status']??'');
    $tanggal_kembali=$status=='kembali'?date('Y-m-d'):NULL;
    if(empty($tanggal_jatuh_tempo)){$error="Jatuh tempo harus diisi!";}
    else{
        $stmt=$conn->prepare("UPDATE loans SET tanggal_jatuh_tempo=?,status=?,tanggal_kembali=? WHERE id=?");
        $stmt->bind_param("sssi",$tanggal_jatuh_tempo,$status,$tanggal_kembali,$loan_id);
        if($stmt->execute()){
            if($status=='kembali'&&$loan['status']=='dipinjam'){
                $dets=$conn->query("SELECT book_id,jumlah FROM loan_details WHERE loan_id=$loan_id");
                while($d=$dets->fetch_assoc()){$conn->query("UPDATE books SET stok=stok+".$d['jumlah']." WHERE id=".$d['book_id']);}
            }
            header("Location: index.php?success=1");exit;
        }else{$error="Gagal: ".$stmt->error;}$stmt->close();
    }
}
$pageTitle="Edit Peminjaman | Perpustakaan"; include '../../layouts/header.php';
?>
<div class="glass-panel"><span class="school-badge">Peminjaman</span><h1 class="page-title">Edit Peminjaman</h1><p class="muted-text" style="margin:0">Ubah status atau jatuh tempo.</p></div>
<?php if(isset($error)):?><script>document.addEventListener('DOMContentLoaded',function(){errorAlert('<?=addslashes($error)?>')});</script><?php endif;?>
<div class="glass-panel" style="margin-bottom:0"><form method="POST">
    <div class="form-group"><label class="form-label">Member</label><input type="text" class="form-input" value="<?=htmlspecialchars($loan['member_nama'])?>" disabled></div>
    <div class="form-group"><label class="form-label">Buku Dipinjam</label>
        <div style="border:1px solid var(--border);border-radius:10px;padding:0.65rem 0.85rem;background:var(--surface-alt)">
        <?php while($d=$details->fetch_assoc()):?><div style="font-size:0.82rem;padding:0.2rem 0"><?=htmlspecialchars($d['judul'])?> <span class="badge badge-secondary" style="font-size:0.6rem">×<?=$d['jumlah']?></span></div><?php endwhile;?>
        </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="form-group"><label class="form-label">Tanggal Pinjam</label><input type="text" class="form-input" value="<?=date('d-m-Y',strtotime($loan['tanggal_pinjam']))?>" disabled></div>
        <div class="form-group"><label class="form-label">Jatuh Tempo <span style="color:#ef4444">*</span></label><input type="date" name="tanggal_jatuh_tempo" class="form-input" value="<?=$loan['tanggal_jatuh_tempo']?>" required></div>
    </div>
    <div class="form-group"><label class="form-label">Status <span style="color:#ef4444">*</span></label>
        <select name="status" class="form-select" required><option value="dipinjam" <?=$loan['status']=='dipinjam'?'selected':''?>>Dipinjam</option><option value="kembali" <?=$loan['status']=='kembali'?'selected':''?>>Kembali</option></select>
        <small class="form-hint">Ubah ke "Kembali" → stok buku otomatis dikembalikan.</small>
    </div>
    <div style="display:flex;gap:0.5rem;margin-top:0.25rem"><button type="submit" name="submit" class="btn-school">Update</button><a href="index.php" class="btn-secondary">Kembali</a></div>
</form></div>
<?php include '../../layouts/footer.php';?>
