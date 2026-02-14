<?php
session_start();
include '../config/koneksi.php';
if($_SESSION['role']!="admin"){ die("akses ditolak"); }

$id = $_GET['id'];
$action = $_GET['action'];

if($action=="approve"){
    $q = mysqli_query($conn, "SELECT alat_id FROM peminjaman WHERE id='$id'");
    $d = mysqli_fetch_assoc($q);
    $alat_id = $d['alat_id'];

    mysqli_query($conn, "UPDATE alat SET stok=stok-1 WHERE id='$alat_id'");
    mysqli_query($conn, "UPDATE peminjaman SET status='Disetujui' WHERE id='$id'");
}elseif($action=="reject"){
    mysqli_query($conn, "UPDATE peminjaman SET status='Ditolak' WHERE id='$id'");
}

header("location:peminjaman.php");
