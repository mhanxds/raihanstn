<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}
$id=intval($_GET['id']??0);
$stmt=$conn->prepare("SELECT * FROM books WHERE id=?");$stmt->bind_param("i",$id);$stmt->execute();$data=$stmt->get_result()->fetch_assoc();$stmt->close();
if(!$data){header("Location: index.php");exit;}
if(isset($_POST['submit'])){
    $category_id=!empty($_POST['category_id'])?intval($_POST['category_id']):null;
    $author_id=!empty($_POST['author_id'])?intval($_POST['author_id']):null;
    $publisher_id=!empty($_POST['publisher_id'])?intval($_POST['publisher_id']):null;
    $judul=trim($_POST['judul']??'');$tahun_terbit=!empty($_POST['tahun_terbit'])?intval($_POST['tahun_terbit']):null;
    $isbn=trim($_POST['isbn']??'');$stok=intval($_POST['stok']??0);
    if(empty($judul)){$error="Judul harus diisi!";}
    else{$stmt=$conn->prepare("UPDATE books SET category_id=?,author_id=?,publisher_id=?,judul=?,tahun_terbit=?,isbn=?,stok=? WHERE id=?");
        $stmt->bind_param("iiisisii",$category_id,$author_id,$publisher_id,$judul,$tahun_terbit,$isbn,$stok,$id);
        if($stmt->execute()){header("Location: index.php?success=1");exit;}else{$error="Gagal: ".$stmt->error;}$stmt->close();}
}
$pageTitle="Edit Buku | Perpustakaan"; include '../../layouts/header.php';
$authors=$conn->query("SELECT id,nama FROM authors ORDER BY nama");
$publishers=$conn->query("SELECT id,nama FROM publishers ORDER BY nama");
?>
<div class="glass-panel"><span class="school-badge">Buku</span><h1 class="page-title">Edit Buku</h1><p class="muted-text" style="margin:0">Ubah data buku.</p></div>
<?php if(isset($error)):?><script>document.addEventListener('DOMContentLoaded',function(){errorAlert('<?=addslashes($error)?>')});</script><?php endif;?>
<div class="glass-panel" style="margin-bottom:0"><form method="POST">
    <div class="form-group"><label class="form-label">Kategori</label><select name="category_id" class="form-select" id="categorySelect"><option value="">-- Pilih --</option></select></div>
    <div class="form-group"><label class="form-label">Judul Buku <span style="color:#ef4444">*</span></label><input type="text" name="judul" class="form-input" value="<?=htmlspecialchars($data['judul'])?>" required></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="form-group"><label class="form-label">Penulis</label>
            <select name="author_id" class="form-select"><option value="">-- Pilih --</option>
            <?php while($r=$authors->fetch_assoc()):?><option value="<?=$r['id']?>" <?=$data['author_id']==$r['id']?'selected':''?>><?=htmlspecialchars($r['nama'])?></option><?php endwhile;?></select>
        </div>
        <div class="form-group"><label class="form-label">Penerbit</label>
            <select name="publisher_id" class="form-select"><option value="">-- Pilih --</option>
            <?php while($r=$publishers->fetch_assoc()):?><option value="<?=$r['id']?>" <?=$data['publisher_id']==$r['id']?'selected':''?>><?=htmlspecialchars($r['nama'])?></option><?php endwhile;?></select>
        </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem">
        <div class="form-group"><label class="form-label">Tahun Terbit</label><input type="number" name="tahun_terbit" class="form-input" value="<?=$data['tahun_terbit']?>"></div>
        <div class="form-group"><label class="form-label">ISBN</label><input type="text" name="isbn" class="form-input" value="<?=htmlspecialchars($data['isbn'])?>"></div>
        <div class="form-group"><label class="form-label">Stok</label><input type="number" name="stok" class="form-input" value="<?=$data['stok']?>" min="0"></div>
    </div>
    <div style="display:flex;gap:0.5rem;margin-top:0.25rem"><button type="submit" name="submit" class="btn-school">Update</button><a href="index.php" class="btn-secondary">Kembali</a></div>
</form></div>
<script>document.addEventListener('DOMContentLoaded',function(){loadCategories(<?=json_encode($data['category_id'])?>)});</script>
<?php include '../../layouts/footer.php';?>
