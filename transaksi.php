<?php
session_start();
require 'koneksi.php';

if($_SESSION['level'] != 'kasir'){
    header("Location: login.php");
    exit;
}

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* TAMBAH KE KERANJANG */
if(isset($_POST['tambah'])){

    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];

    $q = mysqli_query($conn,
        "SELECT * FROM barang WHERE id_barang='$id_barang'");
    $b = mysqli_fetch_array($q);

    if($jumlah > $b['stok']){
        echo "<script>alert('Stok tidak cukup!');</script>";
    }else{

        $_SESSION['cart'][] = [
            'id_barang' => $id_barang,
            'nama' => $b['nama_barang'],
            'harga' => $b['harga_jual'],
            'jumlah' => $jumlah,
            'subtotal' => $b['harga_jual'] * $jumlah
        ];
    }
}

/* HAPUS ITEM */
if(isset($_GET['hapus'])){
    unset($_SESSION['cart'][$_GET['hapus']]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

/* CHECKOUT */
if(isset($_POST['checkout'])){

    $bayar = $_POST['bayar'];

    $total = 0;

    foreach($_SESSION['cart'] as $item){
        $total += $item['subtotal'];
    }

    if($bayar < $total){
        echo "<script>alert('Uang kurang!');</script>";
    }else{

        $kembalian = $bayar - $total;

        mysqli_query($conn,"
        INSERT INTO penjualan
        (tanggal,total,bayar,kembalian)
        VALUES
        (NOW(),'$total','$bayar','$kembalian')
        ");

        $id_jual = mysqli_insert_id($conn);

        foreach($_SESSION['cart'] as $item){

            mysqli_query($conn,"
            INSERT INTO detail_penjualan
            (id_jual,id_barang,jumlah,harga,subtotal)
            VALUES
            (
                '$id_jual',
                '{$item['id_barang']}',
                '{$item['jumlah']}',
                '{$item['harga']}',
                '{$item['subtotal']}'
            )
            ");

            mysqli_query($conn,"
            UPDATE barang
            SET stok = stok - {$item['jumlah']}
            WHERE id_barang = {$item['id_barang']}
            ");
        }

        unset($_SESSION['cart']);

        header("Location: struk.php?id=$id_jual");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Kasir</title>

    <style>
        body{
    font-family: Arial;
    background:#f2f2f2;
    text-align:center;
}

.box{
    background:white;
    width:350px;
    margin:auto;
    padding:15px;
    border:1px solid #ccc;
}

table{
    margin:auto;
    border-collapse:collapse;
    background:white;
    min-width:600px;
}

th,td{
    border:1px solid #ccc;
    padding:8px;
}

select{
    width:90%;
    padding:5px;
    margin:5px;
}

input[name="jumlah"]{
    width:90%;
    padding:5px;
}

input[name="bayar"]{
    width:150px;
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

<h2>TRANSAKSI KASIR</h2>

<div class="box">

<form method="POST">

    Barang<br>

    <select name="id_barang" required>
        <?php
        $data = mysqli_query($conn,
            "SELECT * FROM barang ORDER BY nama_barang ASC");

        while($d = mysqli_fetch_array($data)){
            echo "<option value='$d[id_barang]'>
            $d[nama_barang] (Stok: $d[stok])
            </option>";
        }
        ?>
    </select>

    <br>

    Jumlah<br>
    <input type="number" name="jumlah" min="1" required>

    <br>

    <button name="tambah">Tambah</button>

</form>

</div>

<br>

<h3>Keranjang</h3>

<table>
<tr>
    <th>No</th>
    <th>Barang</th>
    <th>jumlah</th>
    <th>Harga</th>
    <th>Subtotal</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$total = 0;

if(count($_SESSION['cart']) > 0){

    foreach($_SESSION['cart'] as $i => $item){

        $total += $item['subtotal'];
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $item['nama']; ?></td>
    <td><?= $item['jumlah']; ?></td>
    <td>Rp <?= number_format($item['harga']); ?></td>
    <td>Rp <?= number_format($item['subtotal']); ?></td>
    <td>
        <a href="?hapus=<?= $i; ?>">Hapus</a>
    </td>
</tr>

<?php
    }
}else{
?>
<tr>
    <td colspan="6">
        Keranjang masih kosong
    </td>
</tr>
<?php } ?>

</table>

<br>

<h3>Total : Rp <?= number_format($total); ?></h3>

<form method="POST">

    Bayar<br>
    <input type="number"
           name="bayar"
           placeholder="Masukkan uang bayar"
           required>

    <br><br>

    <button name="checkout"
        <?= count($_SESSION['cart']) == 0 ? 'disabled' : ''; ?>>
        Checkout
    </button>

</form>
<br>

<a href="dashboard_kasir.php">
    ← Kembali
</a>

</body>
</html>
