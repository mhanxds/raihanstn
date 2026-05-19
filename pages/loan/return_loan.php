<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}
$id=intval($_GET['id']??0);
if($id<=0){header("Location: index.php");exit;}

// Get loan status
$stmt=$conn->prepare("SELECT id,status FROM loans WHERE id=?");
$stmt->bind_param("i",$id);$stmt->execute();$loan=$stmt->get_result()->fetch_assoc();$stmt->close();
if(!$loan||$loan['status']!='dipinjam'){header("Location: index.php");exit;}

$conn->begin_transaction();
try{
    // Update loan status
    $tanggal_kembali=date('Y-m-d');
    $stmt=$conn->prepare("UPDATE loans SET status='kembali',tanggal_kembali=? WHERE id=?");
    $stmt->bind_param("si",$tanggal_kembali,$id);$stmt->execute();$stmt->close();

    // Return all books stock
    $details=$conn->query("SELECT book_id,jumlah FROM loan_details WHERE loan_id=$id");
    while($d=$details->fetch_assoc()){
        $stmt=$conn->prepare("UPDATE books SET stok=stok+? WHERE id=?");
        $stmt->bind_param("ii",$d['jumlah'],$d['book_id']);$stmt->execute();$stmt->close();
    }
    $conn->commit();
}catch(Exception $e){$conn->rollback();}

header("Location: index.php?returned=1");exit;
