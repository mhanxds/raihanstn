<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}
if(isset($_GET['id'])){
    $loan_id=intval($_GET['id']);
    $conn->begin_transaction();
    try{
        // Check status and restore stock if still borrowed
        $loan=$conn->query("SELECT status FROM loans WHERE id=$loan_id")->fetch_assoc();
        if($loan&&$loan['status']=='dipinjam'){
            $details=$conn->query("SELECT book_id,jumlah FROM loan_details WHERE loan_id=$loan_id");
            while($d=$details->fetch_assoc()){
                $stmt=$conn->prepare("UPDATE books SET stok=stok+? WHERE id=?");
                $stmt->bind_param("ii",$d['jumlah'],$d['book_id']);$stmt->execute();$stmt->close();
            }
        }
        $conn->query("DELETE FROM loan_details WHERE loan_id=$loan_id");
        $conn->query("DELETE FROM loans WHERE id=$loan_id");
        $conn->commit();
    }catch(Exception $e){$conn->rollback();}
}
header("Location: index.php");exit;
