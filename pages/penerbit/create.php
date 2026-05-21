<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}
if(isset($_POST['submit'])){
    $nama=trim($_POST['nama']??'');
    if(empty($nama)){$error="Nama penerbit harus diisi!";}
    else{$stmt=$conn->prepare("INSERT INTO publishers (nama) VALUES (?)");$stmt->bind_param("s",$nama);
        if($stmt->execute()){header("Location: index.php?success=1");exit;}else{$error="Gagal: ".$stmt->error;}$stmt->close();}
}
$pageTitle="Tambah Penerbit | Perpustakaan"; include '../../layouts/header.php';
?>
<div class="glass-panel"><span class="school-badge">Penerbit</span><h1 class="page-title">Tambah Penerbit</h1><p class="muted-text" style="margin:0">Daftarkan penerbit baru.</p></div>
<?php if(isset($error)):?><script>document.addEventListener('DOMContentLoaded',function(){errorAlert('<?=addslashes($error)?>')});</script><?php endif;?>
<div class="glass-panel" style="margin-bottom:0"><form method="POST">
    <div class="form-group"><label class="form-label">Nama Penerbit <span style="color:#ef4444">*</span></label><input type="text" name="nama" class="form-input" placeholder="Nama penerbit" required></div>
    <div style="display:flex;gap:0.5rem"><button type="submit" name="submit" class="btn-school">Simpan</button><a href="index.php" class="btn-secondary">Kembali</a></div>
</form></div>
<?php include '../../layouts/footer.php';?>
