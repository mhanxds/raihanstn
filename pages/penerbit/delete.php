<?php
session_start(); include '../../config/koneksi.php';
if(!isset($_SESSION['login'])){header("Location: ../../auth/login.php");exit;}
if(isset($_GET['id'])){$id=intval($_GET['id']);$stmt=$conn->prepare("DELETE FROM publishers WHERE id=?");$stmt->bind_param("i",$id);$stmt->execute();$stmt->close();}
header("Location: index.php");exit;
