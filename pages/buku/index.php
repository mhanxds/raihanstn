<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}
$pageTitle='Data Buku | Perpustakaan'; include '../../layouts/header.php';
$data=$conn->query("SELECT b.*, c.nama AS kategori, a.nama AS penulis, p.nama AS penerbit FROM books b LEFT JOIN categories c ON b.category_id=c.id LEFT JOIN authors a ON b.author_id=a.id LEFT JOIN publishers p ON b.publisher_id=p.id ORDER BY b.id DESC");
$success=isset($_GET['success'])&&$_GET['success']==1;
?>
<div class="glass-panel" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div><span class="school-badge">Koleksi</span><h1 class="page-title">Data Buku</h1><p class="muted-text" style="margin:0">Kelola seluruh data buku perpustakaan.</p></div>
    <a href="create.php" class="btn-school"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Tambah Buku</a>
</div>
<div class="glass-panel" style="margin-bottom:0"><div class="table-wrapper"><table class="data-table"><thead><tr><th>No</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>ISBN</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
<?php $no=1;while($row=$data->fetch_assoc()):?>
<tr>
    <td><strong><?=$no++?></strong></td>
    <td class="table-truncate"><?=htmlspecialchars($row['judul'])?></td>
    <td><?php if($row['kategori']):?><span class="badge badge-info"><?=htmlspecialchars($row['kategori'])?></span><?php else:?><span class="badge badge-secondary">-</span><?php endif;?></td>
    <td><?=htmlspecialchars($row['penulis']??'-')?></td>
    <td><?=htmlspecialchars($row['penerbit']??'-')?></td>
    <td><?=$row['tahun_terbit']?></td>
    <td><?=htmlspecialchars($row['isbn'])?></td>
    <td><span style="font-weight:700;color:<?=$row['stok']>0?'#16a34a':'#ef4444'?>"><?=$row['stok']?></span></td>
    <td><div class="actions-row">
        <a href="update.php?id=<?=$row['id']?>" class="btn-icon btn-icon-blue" title="Edit"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg></a>
        <a href="#" class="btn-icon btn-icon-red" title="Hapus" onclick="showConfirmDialog('Yakin hapus buku ini?',function(){window.location.href='delete.php?id=<?=$row['id']?>'});return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></a>
    </div></td>
</tr>
<?php endwhile;?></tbody></table></div></div>
<?php if($success):?><script>document.addEventListener('DOMContentLoaded',function(){successAlert('Buku berhasil disimpan!')});</script><?php endif;?>
<?php include '../../layouts/footer.php';?>