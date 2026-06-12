<?php
require 'koneksi.php';

$id = $_GET['id'];

// ambil data penjualan
$penjualan = mysqli_query($conn, "SELECT * FROM penjualan WHERE id_jual='$id'");
$p = mysqli_fetch_array($penjualan);

// ambil detail + barang
$detail = mysqli_query($conn, "
SELECT d.*, b.nama_barang 
FROM detail_penjualan d
JOIN barang b ON d.id_barang = b.id_barang
WHERE d.id_jual='$id'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembelian</title>

    <style>
        body{
            font-family: Arial;
            background:#f2f2f2;
            text-align:center;
        }

        .struk{
            background:white;
            width:300px;
            margin:auto;
            padding:15px;
            border:1px solid #ccc;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        th, td{
            border:1px solid #ccc;
            padding:5px;
            font-size:12px;
        }

        .info{
            text-align:left;
            font-size:14px;
        }

        a{
            text-decoration:none;
        }

        button{
            padding:8px 12px;
            cursor:pointer;
            margin-top:10px;
        }

        /* ❗ SUPAYA TIDAK IKUT TERPRINT */
        @media print {
            button, a{
                display:none;
            }

            body{
                background:white;
            }
        }
    </style>
</head>

<body>

<div class="struk">

<h3>STRUK PEMBELIAN</h3>
<hr>

<div class="info">
Tanggal: <?= $p['tanggal']; ?>
</div>

<table>
<tr>
    <th>Barang</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Subtotal</th>
</tr>

<?php while ($d = mysqli_fetch_array($detail)) { ?>
<tr>
    <td><?= $d['nama_barang']; ?></td>
    <td><?= $d['harga']; ?></td>
    <td><?= $d['jumlah']; ?></td>
    <td><?= $d['subtotal']; ?></td>
</tr>
<?php } ?>
</table>

<br>

<div class="info">
Total: <?= $p['total']; ?><br>
Bayar: <?= $p['bayar']; ?><br>
Kembalian: <?= $p['kembalian']; ?>
</div>

<br>
<hr>

<!-- TOMBOL CETAK -->
<button onclick="window.print()"> Cetak Struk</button>

<br><br>

<a href="dashboard_kasir.php">← Kembali</a>

</div>

</body>
</html>