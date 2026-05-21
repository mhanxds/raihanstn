<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}
if(isset($_POST['submit'])){
    $category_id=!empty($_POST['category_id'])?intval($_POST['category_id']):null;
    $author_id=!empty($_POST['author_id'])?intval($_POST['author_id']):null;
    $publisher_id=!empty($_POST['publisher_id'])?intval($_POST['publisher_id']):null;
    $judul=trim($_POST['judul']??'');$tahun_terbit=!empty($_POST['tahun_terbit'])?intval($_POST['tahun_terbit']):null;
    $isbn=trim($_POST['isbn']??'');$stok=intval($_POST['stok']??0);
    if(empty($judul)){$error="Judul buku harus diisi!";}
    else{$stmt=$conn->prepare("INSERT INTO books (category_id,author_id,publisher_id,judul,tahun_terbit,isbn,stok) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("iiisisi",$category_id,$author_id,$publisher_id,$judul,$tahun_terbit,$isbn,$stok);
        if($stmt->execute()){header("Location: index.php?success=1");exit;}else{$error="Gagal: ".$stmt->error;}$stmt->close();}
}
$pageTitle="Tambah Buku | Perpustakaan"; include '../../layouts/header.php';
$authors=$conn->query("SELECT id,nama FROM authors ORDER BY nama");
$publishers=$conn->query("SELECT id,nama FROM publishers ORDER BY nama");
?>
<div class="glass-panel"><span class="school-badge">Buku</span><h1 class="page-title">Tambah Buku</h1><p class="muted-text" style="margin:0">Masukkan data buku baru ke perpustakaan.</p></div>
<?php if(isset($error)):?><script>document.addEventListener('DOMContentLoaded',function(){errorAlert('<?=addslashes($error)?>')});</script><?php endif;?>
<div class="glass-panel" style="margin-bottom:0"><form method="POST">

    <!-- Section: Info Utama -->
    <div class="form-section">
        <div class="form-section-title">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            Informasi Buku
        </div>
        <div class="form-group">
            <label class="form-label">Judul Buku <span style="color:#ef4444">*</span></label>
            <input type="text" name="judul" class="form-input" placeholder="Masukkan judul buku" required>
        </div>
        <div class="form-group">
            <label class="form-label">Kategori</label>
            <div style="display:flex;gap:0.5rem;align-items:stretch">
                <select name="category_id" class="form-select" id="categorySelect" style="flex:1"><option value="">-- Pilih Kategori --</option></select>
                <button type="button" class="btn-add-category" onclick="toggleFloatingForm()" title="Tambah Kategori">+</button>
            </div>
        </div>
    </div>

    <!-- Section: Penulis & Penerbit -->
    <div class="form-section">
        <div class="form-section-title">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            Penulis & Penerbit
        </div>
        <div class="form-row form-row-2">
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Penulis</label>
                <select name="author_id" class="form-select"><option value="">-- Pilih Penulis --</option>
                <?php while($r=$authors->fetch_assoc()):?><option value="<?=$r['id']?>"><?=htmlspecialchars($r['nama'])?></option><?php endwhile;?></select>
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Penerbit</label>
                <select name="publisher_id" class="form-select"><option value="">-- Pilih Penerbit --</option>
                <?php while($r=$publishers->fetch_assoc()):?><option value="<?=$r['id']?>"><?=htmlspecialchars($r['nama'])?></option><?php endwhile;?></select>
            </div>
        </div>
    </div>

    <!-- Section: Detail Publikasi -->
    <div class="form-section">
        <div class="form-section-title">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Detail Publikasi
        </div>
        <div class="form-row form-row-3">
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-input" placeholder="2024">
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" class="form-input" placeholder="978-xxx-xxx">
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-input" value="0" min="0">
            </div>
        </div>
    </div>

    <div style="display:flex;gap:0.5rem;margin-top:0.25rem"><button type="submit" name="submit" class="btn-school">Simpan</button><a href="index.php" class="btn-secondary">Kembali</a></div>
</form></div>
<script>document.addEventListener('DOMContentLoaded',function(){loadCategories()});</script>
<div class="floating-form-overlay" id="floatingOverlay" onclick="event.target.id==='floatingOverlay'&&toggleFloatingForm()">
<div class="floating-form" id="floatingForm"><div class="floating-form-header"><h4 class="floating-form-title">Tambah Kategori</h4><button class="floating-form-close" onclick="toggleFloatingForm()">×</button></div>
<div id="floatingMessage"></div><input type="text" id="categoryName" placeholder="Nama Kategori" required><textarea id="categoryDesc" placeholder="Deskripsi (opsional)" rows="2"></textarea>
<button class="btn-submit" id="submitBtn" onclick="tambahKategori()">Simpan Kategori</button></div></div>
<?php include '../../layouts/footer.php';?>
