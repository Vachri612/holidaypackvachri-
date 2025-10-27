<?php
include "koneksi.php";

// Ambil data pelanggan & paket untuk dropdown
$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
$paket = mysqli_query($koneksi, "SELECT * FROM paket");

if (isset($_POST['simpan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_paket = $_POST['id_paket'];
    $jumlah = $_POST['jumlah_orang'];
    $tanggal = $_POST['tanggal_pesan'];

    // Ambil harga paket
    $q = mysqli_query($koneksi, "SELECT harga FROM paket WHERE id_paket='$id_paket'");
    $data = mysqli_fetch_assoc($q);
    $harga = $data['harga'];

    $total = $harga * $jumlah;

    $sql = "INSERT INTO pemesanan (id_pelanggan, id_paket, jumlah_orang, total_harga, tanggal_pesan)
            VALUES ('$id_pelanggan','$id_paket','$jumlah','$total','$tanggal')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pemesanan</title>
</head>
<body>
    <h2>➕ Tambah Pemesanan</h2>
    <form method="post">
        <label>Pelanggan:</label><br>
        <select name="id_pelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>
            <option value="">VIP</option>
            <option value="">VVIP</option>
            <?php while ($pl = mysqli_fetch_assoc($pelanggan)) { ?>
                <option value="<?= $pl['id_pelanggan']; ?>"><?= $pl['nama_pelanggan']; ?></option>
            <?php } ?>
        </select><br><br>

        <label>Paket Liburan:</label><br>
        <select name="id_paket" required>
            <option value="">-- Pilih Paket --</option>
            <option value="">PAKET PREMIUM</option>
            <option value="">PAKET ELITE GLOBAL</option>
            <?php while ($pk = mysqli_fetch_assoc($paket)) { ?>
                <option value="<?= $pk['id_paket']; ?>"><?= $pk['nama_paket']; ?> (Rp <?= number_format($pk['harga'],0,',','.'); ?>)</option>
            <?php } ?>
        </select><br><br>

        <label>Jumlah Orang:</label><br>
        <input type="number" name="jumlah_orang" required><br><br>

        <label>Tanggal Pesan:</label><br>
        <input type="date" name="tanggal_pesan" required><br><br>


        <label for=""></label>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</body>
</html>
