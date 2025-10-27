<?php
include "koneksi.php";

// Join untuk menampilkan data pelanggan + paket
$query = "SELECT p.id_pemesanan, pl.nama_pelanggan, pl.no_hp, pl.email,
                 pk.nama_paket, pk.durasi_hari, pk.harga,
                 p.jumlah_orang, p.total_harga, p.tanggal_pesan
          FROM pemesanan p
          JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
          JOIN paket pk ON p.id_paket = pk.id_paket";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pemesanan Paket Liburan</title>
</head>
<body>
    <h2>📋 Data Pemesanan</h2>
    <a href="tambah.php">➕ Tambah Pemesanan</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>No HP</th>
            <th>Email</th>
            <th>Paket</th>
            <th>Durasi</th>
            <th>Harga</th>
            <th>Jumlah Orang</th>
            <th>Total Harga</th>
            <th>Tanggal Pesan</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id_pemesanan']; ?></td>
                <td><?= $row['nama_pelanggan']; ?></td>
                <td><?= $row['no_hp']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><?= $row['nama_paket']; ?></td>
                <td><?= $row['durasi_hari']; ?> hari</td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= $row['jumlah_orang']; ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                <td><?= $row['tanggal_pesan']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
