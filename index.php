<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-100 min-h-screen flex flex-col items-center">
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold text-pink-700 text-center mb-6">📦 Data Barang</h1>
        <div class="flex justify-end mb-4">
            <a href="tambah.php" class="bg-pink-500 text-white px-4 py-2 rounded-lg hover:bg-pink-600">+ Tambah Barang</a>
        </div>
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-pink-300 text-pink-900">
                        <th class="py-3 px-4 border">ID</th>
                        <th class="py-3 px-4 border">Nama Barang</th>
                        <th class="py-3 px-4 border">Stok</th>
                        <th class="py-3 px-4 border">Harga</th>
                        <th class="py-3 px-4 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($koneksi, "SELECT * FROM barang");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr class='hover:bg-pink-50'>
                            <td class='py-2 px-4 border'>{$row['id_barang']}</td>
                            <td class='py-2 px-4 border'>{$row['nama_barang']}</td>
                            <td class='py-2 px-4 border'>{$row['stok']}</td>
                            <td class='py-2 px-4 border'>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                            <td class='py-2 px-4 border'>
                                <a href='ubah.php?id={$row['id_barang']}' class='bg-yellow-400 text-white px-2 py-1 rounded hover:bg-yellow-500'>Ubah</a>
                                <a href='hapus.php?id={$row['id_barang']}' onclick=\"return confirm('Yakin hapus?')\" class='bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600'>Hapus</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
