<?php 
include "koneksi.php"; 
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-md w-96">
        <h2 class="text-2xl font-bold text-pink-700 mb-4">Ubah Barang</h2>
        <form method="post">
            <input type="text" name="nama_barang" value="<?= $data['nama_barang'] ?>" class="w-full p-2 border rounded mb-3 focus:outline-pink-400" required>
            <input type="number" name="stok" value="<?= $data['stok'] ?>" class="w-full p-2 border rounded mb-3 focus:outline-pink-400" required>
            <input type="number" name="harga" value="<?= $data['harga'] ?>" class="w-full p-2 border rounded mb-3 focus:outline-pink-400" required>
            <div class="flex justify-between">
                <a href="index.php" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Kembali</a>
                <button type="submit" name="ubah" class="bg-yellow-400 text-white px-4 py-2 rounded hover:bg-yellow-500">Ubah</button>
            </div>
        </form>
    </div>
</body>
</html>

<?php
if (isset($_POST['ubah'])) {
    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    $query = mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', stok='$stok', harga='$harga' WHERE id_barang='$id'");
    if ($query) {
        echo "<script>alert('Data berhasil diubah!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data!');</script>";
    }
}
?>
