<?php
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $query = $conn->query("
        DELETE FROM books
        WHERE id = '$id'
    ");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Data gagal dihapus!";
    }

} else {
    header("Location: index.php");
    exit;
}
?>