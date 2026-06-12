<?php
require 'koneksi.php';

// SIMPAN DATA
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO barang (nama_barang, harga_jual, stok)
    VALUES ('$nama', '$harga', '$stok')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f2f2f2;
            text-align:center;
        }

        table{
            margin:auto;
            border-collapse:collapse;
            background:white;
        }

        th, td{
            border:1px solid #ccc;
            padding:8px 15px;
        }

        th{
            background:#ddd;
        }

        input{
            padding:5px;
        }

        button{
            padding:5px 10px;
        }

        a{
            text-decoration:none;
        }
    </style>
</head>
<body>

<h2>DATA BARANG</h2>

<form method="POST">
    Nama Barang :
    <input type="text" name="nama" required>

    Harga :
    <input type="number" name="harga" required>

    Stok :
    <input type="number" name="stok" required>

    <button name="simpan">Simpan</button>
</form>

<br>

<table>
<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM barang");

while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama_barang']; ?></td>
    <td>Rp <?= number_format($d['harga_jual'],0,',','.'); ?></td>
    <td><?= $d['stok']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_barang']; ?>">Edit</a> |
        <a href="hapus.php?id=<?= $d['id_barang']; ?>"
           onclick="return confirm('Yakin hapus?')">
           Hapus
        </a>
    </td>
</tr>
<?php } ?>

</table>

<br>

<a href="dashboard_admin.php">← Kembali</a>

</body>
</html>