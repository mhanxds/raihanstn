<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}
$pageTitle='Data Penerbit | Perpustakaan'; include '../../layouts/header.php';
$data=$conn->query("SELECT p.*, (SELECT COUNT(*) FROM books WHERE publisher_id=p.id) as total_buku FROM publishers p ORDER BY p.id DESC");
$success=isset($_GET['success'])&&$_GET['success']==1;
?>
<div class="glass-panel" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div><span class="school-badge">Master Data</span><h1 class="page-title">Data Penerbit</h1><p class="muted-text" style="margin:0">Kelola data penerbit buku.</p></div>
    <a href="create.php" class="btn-school"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Tambah Penerbit</a>
</div>
<div class="glass-panel" style="margin-bottom:0"><div class="table-wrapper"><table class="data-table"><thead><tr><th>No</th><th>Nama Penerbit</th><th>Total Buku</th><th>Tgl Dibuat</th><th>Aksi</th></tr></thead><tbody>
<?php $no=1;while($row=$data->fetch_assoc()):?>
<tr><td><strong><?=$no++?></strong></td><td><?=htmlspecialchars($row['nama'])?></td><td><span class="badge badge-info"><?=$row['total_buku']?> buku</span></td><td><?=date('d M Y',strtotime($row['created_at']))?></td>
<td><div class="actions-row">
    <a href="update.php?id=<?=$row['id']?>" class="btn-icon btn-icon-blue" title="Edit"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg></a>
    <a href="#" class="btn-icon btn-icon-red" title="Hapus" onclick="showConfirmDialog('Yakin hapus penerbit ini?',function(){window.location.href='delete.php?id=<?=$row['id']?>'});return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></a>
</div></td></tr>
<?php endwhile;?></tbody></table></div></div>
<?php if($success):?><script>document.addEventListener('DOMContentLoaded',function(){successAlert('Penerbit berhasil disimpan!')});</script><?php endif;?>
<?php include '../../layouts/footer.php';?>
