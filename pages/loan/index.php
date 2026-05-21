<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}
$pageTitle='Data Peminjaman | Perpustakaan'; include '../../layouts/header.php';

// Group loans
$query="SELECT l.id, m.nama as member_nama, l.tanggal_pinjam, l.tanggal_jatuh_tempo, l.tanggal_kembali, l.status
        FROM loans l JOIN members m ON l.member_id=m.id ORDER BY l.tanggal_pinjam DESC";
$loans=$conn->query($query);
$success=isset($_GET['success'])&&$_GET['success']==1;
$returned=isset($_GET['returned'])&&$_GET['returned']==1;
?>
<div class="glass-panel" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <div><span class="school-badge">Peminjaman</span><h1 class="page-title">Data Peminjaman</h1><p class="muted-text" style="margin:0">Kelola seluruh data peminjaman buku.</p></div>
    <a href="create.php" class="btn-school"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Tambah Peminjaman</a>
</div>
<div class="glass-panel" style="margin-bottom:0"><div class="table-wrapper"><table class="data-table"><thead><tr><th>No</th><th>Member</th><th>Buku Dipinjam</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php $no=1;while($loan=$loans->fetch_assoc()):
    // get detail books for this loan
    $details=$conn->query("SELECT b.judul, ld.jumlah FROM loan_details ld JOIN books b ON ld.book_id=b.id WHERE ld.loan_id=".$loan['id']);
    $jatuh_tempo=strtotime($loan['tanggal_jatuh_tempo']);
    $terlambat=$loan['status']==='dipinjam'&&$jatuh_tempo<time();
?>
<tr>
    <td><strong><?=$no++?></strong></td>
    <td><?=htmlspecialchars($loan['member_nama'])?></td>
    <td><?php while($d=$details->fetch_assoc()):?><div style="font-size:0.78rem;line-height:1.5"><?=htmlspecialchars($d['judul'])?> <span class="badge badge-secondary" style="font-size:0.6rem">×<?=$d['jumlah']?></span></div><?php endwhile;?></td>
    <td><?=date('d M Y',strtotime($loan['tanggal_pinjam']))?></td>
    <td>
        <span style="color:<?=$terlambat?'#ef4444':'inherit'?>;font-weight:<?=$terlambat?'600':'400'?>"><?=date('d M Y',$jatuh_tempo)?></span>
        <?php if($terlambat):?><span class="badge badge-warning" style="margin-left:3px;font-size:0.58rem">Terlambat</span><?php endif;?>
    </td>
    <td><?php if($loan['status']==='dipinjam'):?><span class="badge badge-warning">Dipinjam</span><?php else:?><span class="badge badge-success">Kembali</span><?php endif;?></td>
    <td><div class="actions-row">
        <?php if($loan['status']==='dipinjam'):?>
        <a href="#" class="btn-icon btn-icon-green" title="Kembalikan" onclick="showConfirmDialog('Kembalikan buku?',function(){window.location.href='return_loan.php?id=<?=$loan['id']?>'});return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7v6h6"/><path d="M21 17a9 9 0 00-9-9 9 9 0 00-6 2.3L3 13"/></svg></a>
        <?php endif;?>
        <a href="#" class="btn-icon btn-icon-red" title="Hapus" onclick="showConfirmDialog('Hapus peminjaman?',function(){window.location.href='delete.php?id=<?=$loan['id']?>'});return false;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></a>
    </div></td>
</tr>
<?php endwhile;?></tbody></table></div></div>
<?php if($success):?><script>document.addEventListener('DOMContentLoaded',function(){successAlert('Peminjaman berhasil disimpan!')});</script><?php endif;?>
<?php if($returned):?><script>document.addEventListener('DOMContentLoaded',function(){successAlert('Buku berhasil dikembalikan!')});</script><?php endif;?>
<?php include '../../layouts/footer.php';?>
