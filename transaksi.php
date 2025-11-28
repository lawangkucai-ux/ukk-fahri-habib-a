
<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$query = "
    SELECT t.id_transaksi, b.nama_barang, t.peminjaman, t.jenis, t.jumlah, t.catatan, t.tanggal
    FROM transaksi t
    JOIN barang b ON t.barang_id = b.id_barang
    ORDER BY t.tanggal DESC
";
$result = $mysqli->query($query);
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Riwayat Transaksi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #A5D6A7 0%, #66BB6A 100%);
            color: #1B5E20;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: rgba(232, 245, 233, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 1200px;
            text-align: center;
            border: 2px solid #81C784;
            overflow-x: auto;
        }

        h1 {
            color: #2E7D32;
            margin-bottom: 20px;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(46,125,50,0.2);
        }

        p {
            color: #1B5E20;
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #81C784;
            padding: 12px;
            vertical-align: top;
            text-align: left;
        }

        th {
            background: linear-gradient(45deg, #2E7D32, #43A047); 
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #C8E6C9;
        }

        tr:hover {
            background: #A5D6A7;
        }

        .pinjam {
            color: #1B5E20;
            font-weight: bold;
        }

        .kembali {
            color: #388E3C;
            font-weight: bold;
        }

        .button {
            padding: 10px 15px;
            margin: 5px;
            text-decoration: none;
            border-radius: 15px;
            color: white;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
            display: inline-block;
            background: linear-gradient(45deg, #2E7D32, #43A047);
        }

        .button:hover {
            background: linear-gradient(45deg, #1B5E20, #2E7D32);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px;
            }

            h1 {
                font-size: 2em;
            }

            th, td {
                padding: 8px;
                font-size: 0.9em;
            }

            .button {
                padding: 8px 12px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Riwayat Transaksi</h1>

    <p><a class="button" href="index.php">Kembali ke Inventaris</a></p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Peminjam</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Catatan</th>
            <th>Tanggal</th>
        </tr>
        <?php
        $no = 1;
        while ($row = $result->fetch_assoc()):
            $jenisClass = $row['jenis'] === 'pinjam' ? 'pinjam' : 'kembali';
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
            <td><?= htmlspecialchars($row['peminjaman']) ?></td>
            <td class="<?= $jenisClass ?>"><?= htmlspecialchars($row['jenis']) ?></td>
            <td><?= (int)$row['jumlah'] ?></td>
            <td><?= htmlspecialchars($row['catatan']) ?></td>
            <td><?= $row['tanggal'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
