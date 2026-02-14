<?php
session_start();
include '../config/koneksi.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("location:../auth/login.php");
    exit;
}

$id = $_POST['id'];
$nama = $_POST['nama_alat'];
$stok = $_POST['stok'];

if($id){ // update
    mysqli_query($conn,"UPDATE alat SET nama_alat='$nama', stok='$stok' WHERE id='$id'");
}else{ // tambah
    mysqli_query($conn,"INSERT INTO alat (nama_alat, stok) VALUES ('$nama','$stok')");
}

header("location:alat.php");
