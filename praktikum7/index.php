<?php
require_once 'koneksi.php';

// Mengambil data produk dari database dan mengurutkan berdasarkan nama.
$query = "SELECT id, nama_produk, merek, harga, stok
          FROM produk
          ORDER BY nama_produk ASC";
$stmt = $pdo->query($query);
$produk = $stmt->fetchAll();

function e($data) {
    return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka) {
    return 'Rp' . number_format((float) $angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk Laptop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 25px;
            color: #222;
        }
        .container {
            max-width: 950px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }
        h1 { color: #243b53; margin-top: 0; }
        p { color: #555; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th { background: #eaf0f5; }
        tr:nth-child(even) { background: #fafafa; }
        .stok-habis { color: #b42318; font-weight: bold; }
        .stok-tersedia { color: #18794e; }
        .jumlah { margin-top: 18px; font-weight: bold; }
        @media (max-width: 650px) {
            body { padding: 10px; }
            .container { padding: 15px; }
            table { font-size: 13px; }
            th, td { padding: 8px; }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Daftar Produk Laptop</h1>
    <p>Berikut adalah daftar laptop yang tersedia di toko berdasarkan data MySQL.</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Produk</th>
                <th>Merek</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($produk) > 0): ?>
                <?php foreach ($produk as $i => $item): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($item['nama_produk']) ?></td>
                        <td><?= e($item['merek']) ?></td>
                        <td><?= rupiah($item['harga']) ?></td>
                        <td class="<?= $item['stok'] == 0 ? 'stok-habis' : 'stok-tersedia' ?>">
                            <?= e($item['stok']) ?>
                            <?= $item['stok'] == 0 ? '(Habis)' : '' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Belum ada produk yang tersimpan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="jumlah">
        Jumlah produk: <?= count($produk) ?> jenis laptop
    </div>
</div>
</body>
</html>
