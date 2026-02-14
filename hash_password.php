<?php
include 'config/koneksi.php';

$q = mysqli_query($conn, "SELECT * FROM users");
while($data = mysqli_fetch_assoc($q)){
    $id = $data['id'];
    $hash = password_hash($data['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE users SET password='$hash' WHERE id='$id'");
}

echo "Password semua user sudah di-hash!";
