<?php
require 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE barang SET 
        nama_barang='$_POST[nama]',
        harga_jual='$_POST[harga]',
        stok='$_POST[stok]'
        WHERE id_barang='$id'");

    header("Location: barang.php");
}
?>

<h2>Edit Barang</h2>

<form method="POST">
    Nama: <input type="text" name="nama" value="<?= $d['nama_barang']; ?>"><br><br>
    Harga: <input type="number" name="harga" value="<?= $d['harga_jual']; ?>"><br><br>
    Stok: <input type="number" name="stok" value="<?= $d['stok']; ?>"><br><br>

    <button name="update">Update</button>
</form>