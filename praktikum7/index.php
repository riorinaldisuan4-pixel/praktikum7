
<?php
require_once "koneksi.php";

// Mengambil seluruh data produk HP
$sql = "SELECT * FROM produk ORDER BY id ASC";

$stmt = $pdo->query($sql);

// Menggunakan fetchAll()
$dataHP = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data HP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
        }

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

        th {
            background: #263f5b;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f5f8;
        }

        tr:hover {
            background: #e8f1fa;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Daftar Data HP</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Merek</th>
                <th>Harga (Rp)</th>
                <th>Stok</th>
            </tr>
        </thead>

        <tbody>

            <?php if (count($dataHP) > 0): ?>

                <?php foreach ($dataHP as $hp): ?>

                    <tr>
                        <td><?= htmlspecialchars($hp['id']) ?></td>

                        <td><?= htmlspecialchars($hp['nama_produk']) ?></td>

                        <td><?= htmlspecialchars($hp['merek']) ?></td>

                        <td>
                            Rp <?= number_format(
                                (float)$hp['harga'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </td>

                        <td><?= htmlspecialchars($hp['stok']) ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5">
                        Belum ada data HP.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>
