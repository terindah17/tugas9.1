<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-md w-96">
        <h2 class="text-2xl font-bold text-pink-700 mb-4">Tambah Barang</h2>
        <form method="post">
            <input type="text" name="nama_barang" placeholder="Nama Barang" class="w-full p-2 border rounded mb-3 focus:outline-pink-400" required>
            <input type="number" name="stok" placeholder="Stok" class="w-full p-2 border rounded mb-3 focus:outline-pink-400" required>
            <input type="number" name="harga" placeholder="Harga" class="w-full p-2 border rounded mb-3 focus:outline-pink-400" required>
            <div class="flex justify-between">
                <a href="index.php" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Kembali</a>
                <button type="submit" name="simpan" class="bg-pink-500 text-white px-4 py-2 rounded hover:bg-pink-600">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    $query = mysqli_query($koneksi, "INSERT INTO barang (nama_barang, stok, harga) VALUES ('$nama', '$stok', '$harga')");
    if ($query) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah data!');</script>";
    }
}
?>
