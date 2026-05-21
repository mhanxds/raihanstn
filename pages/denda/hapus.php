<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}

if(isset($_GET['id'])){
    $fine_id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM fines WHERE id = ?");
    $stmt->bind_param("i", $fine_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php?success=1");
exit;
