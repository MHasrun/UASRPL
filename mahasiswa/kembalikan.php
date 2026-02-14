<?php
session_start();
include '../config/koneksi.php';

// Cek login & role
if (!isset($_SESSION['role']) || $_SESSION['role'] != "mahasiswa") {
    header("location:../auth/login.php");
    exit;
}

// Validasi parameter
if (!isset($_GET['id'])) {
    $_SESSION['status_kembali'] = 'gagal';
    header("Location: pinjam.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['id'];

// Ambil data peminjaman (harus milik user & status Disetujui)
$q = mysqli_query($conn, "SELECT * FROM peminjaman 
                          WHERE id='$id' 
                          AND user_id='$user_id' 
                          AND status='Disetujui'");
$data = mysqli_fetch_assoc($q);

if ($data) {

    // Update status peminjaman
    mysqli_query($conn, "UPDATE peminjaman 
                         SET status='Selesai' 
                         WHERE id='$id'");

    // Tambah stok alat
    mysqli_query($conn, "UPDATE alat 
                         SET stok = stok + 1 
                         WHERE id='".$data['alat_id']."'");

    $_SESSION['status_kembali'] = 'sukses';

} else {
    $_SESSION['status_kembali'] = 'gagal';
}

// Redirect ke halaman pinjam
header("Location: pinjam.php");
exit;
