<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$result = $mysqli->query("SELECT * FROM barang ORDER BY tanggal_masuk DESC");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventaris Barang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #a5d6a7 0%, #66bb6a 100%);
            color: #1b5e20;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: rgba(240, 255, 240, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(27, 94, 32, 0.3);
            padding: 40px;
            width: 100%;
            max-width: 1200px;
            text-align: center;
            border: 2px solid #81c784;
            overflow-x: auto;
        }

        h1 {
            color: #2e7d32;
            margin-bottom: 20px;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.15);
        }

        p {
            color: #388e3c;
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        /* TABEL */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(27,94,32,0.2);
        }

        th, td {
            border: 1px solid #c8e6c9;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: linear-gradient(45deg, #2e7d32, #66bb6a);
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #e8f5e9;
        }

        tr:hover {
            background: #c8e6c9;
        }

        img.thumb {
            width: 80px;
            height: auto;
            border-radius: 10px;
            border: 2px solid #66bb6a;
        }

        .muted {
            color: #2e7d32;
            font-style: italic;
        }

        /* BUTTONS */
        .btn {
            padding: 8px 12px;
            margin: 2px;
            text-decoration: none;
            border-radius: 15px;
            color: white;
            font-weight: bold;
            transition: .3s ease;
            display: inline-block;
        }

        .btn-edit {
            background: linear-gradient(45deg, #388e3c, #66bb6a);
        }
        .btn-edit:hover {
            background: linear-gradient(45deg, #2e7d32, #43a047);
            transform: translateY(-2px);
        }

        .btn-delete {
            background: linear-gradient(45deg, #4caf50, #81c784);
        }
        .btn-delete:hover {
            background: linear-gradient(45deg, #2e7d32, #4caf50);
            transform: translateY(-2px);
        }

        .btn-pinjam {
            background: linear-gradient(45deg, #81c784, #a5d6a7);
        }
        .btn-pinjam:hover {
            background: linear-gradient(45deg, #66bb6a, #81c784);
            transform: translateY(-2px);
        }

        .btn-kembali {
            background: linear-gradient(45deg, #aed581, #c5e1a5);
        }
        .btn-kembali:hover {
            background: linear-gradient(45deg, #9ccc65, #aed581);
            transform: translateY(-2px);
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Inventaris Barang</h1>
    <p>Hallo Selamatt Datangg</p>

    <p>
        <a href="barang_add.php" class="btn btn-edit">Tambah Barang</a> |
        <a href="transaksi.php" class="btn btn-pinjam">Lihat Transaksi</a> |
        <a href="logout.php" class="btn btn-delete">Logout</a>
    </p>

    <table>
        <thead>
        <tr>
            <th>Foto</th>
            <th>ID Barang</th>
            <th>Nama Barang</th>
            <th>Jenis Barang</th>
            <th>Kode Barang</th>
            <th>Jumlah</th>
            <th>Tersedia</th>
            <th>Tanggal Masuk</th>
            <th>Aksi</th>
        </tr>
        </thead>

        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>

                <td>
                    <?php if (!empty($row['foto']) && file_exists("uploads/" . $row['foto'])): ?>
                        <img src="uploads/<?= htmlspecialchars($row['foto']) ?>" class="thumb">
                    <?php else: ?>
                        <span class="muted">(Tidak ada foto)</span>
                    <?php endif; ?>
                </td>

                <td><?= $row['id_barang'] ?></td>
                <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                <td><?= htmlspecialchars($row['jenis_barang']) ?></td>
                <td><?= htmlspecialchars($row['kode_barang']) ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td><?= $row['tersedia'] ?></td>
                <td><?= $row['tanggal_masuk'] ?></td>

                <td>
                    <a href="barang_edit.php?id=<?= $row['id_barang'] ?>" class="btn btn-edit">Edit</a>
                    <a href="barang_delete.php?id=<?= $row['id_barang'] ?>" class="btn btn-delete" onclick="return confirm('Hapus barang?')">Hapus</a>
                    <a href="pinjam.php?id=<?= $row['id_barang'] ?>" class="btn btn-pinjam">Pinjam</a>
                    <a href="pengembalian.php?id=<?= $row['id_barang'] ?>" class="btn btn-kembali">Kembalikan</a>
                </td>

            </tr>
        <?php endwhile; ?>
        </tbody>

    </table>

</div>

</body>
</html>
