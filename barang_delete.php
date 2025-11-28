<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// Ambil data barang untuk konfirmasi
$query = "SELECT nama_barang, foto FROM barang WHERE id_barang = ?";
$stmt = $mysqli->prepare($query);

// Perbaikan error: handle prepare gagal
if (!$stmt) {
    die("Query prepare gagal: " . $mysqli->error);
}

$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();

if (!$data = $res->fetch_assoc()) {
    die("Barang tidak ditemukan.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $foto = $data['foto'];

    // Hapus file foto jika ada
    if (!empty($foto) && file_exists(__DIR__ . '/uploads/' . $foto)) {
        unlink(__DIR__ . '/uploads/' . $foto);
    }

    // Query delete
    $stmt = $mysqli->prepare("DELETE FROM barang WHERE id_barang = ?");

    // Perbaikan error prepare delete
    if (!$stmt) {
        die("Query delete gagal: " . $mysqli->error);
    }

    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal menghapus barang: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hapus Barang</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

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
            max-width: 500px;
            text-align: center;
            border: 2px solid #81c784;
        }

        h2 {
            color: #2e7d32;
            margin-bottom: 20px;
            font-size: 2em;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.15);
        }

        .error {
            color: #1b5e20;
            background: #c8e6c9;
            border: 1px solid #66bb6a;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        p { color: #388e3c; margin-bottom: 20px; font-size: 1.2em; }

        img {
            width: 120px;
            border-radius: 10px;
            border: 2px solid #66bb6a;
            margin-bottom: 10px;
        }

        .muted { color: #2e7d32; font-style: italic; margin-bottom: 10px; display: block; }

        form { display: flex; flex-direction: column; align-items: center; }

        button[type="submit"] {
            background: linear-gradient(45deg, #43a047, #66bb6a);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(27, 94, 32, 0.3);
            margin: 5px;
        }

        button[type="submit"]:hover {
            background: linear-gradient(45deg, #2e7d32, #43a047);
            transform: translateY(-2px);
        }

        .btn-kembali {
            background: linear-gradient(45deg, #81c784, #a5d6a7);
            color: #1b5e20;
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(51, 105, 30, 0.3);
            margin: 5px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-kembali:hover {
            background: linear-gradient(45deg, #66bb6a, #81c784);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Hapus Barang</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>Apakah Anda yakin ingin menghapus barang "<strong><?= htmlspecialchars($data['nama_barang']) ?></strong>"?</p>

    <?php if (!empty($data['foto']) && file_exists(__DIR__.'/uploads/'.$data['foto'])): ?>
        <img src="uploads/<?= htmlspecialchars($data['foto']) ?>" alt="Foto Barang"><br>
    <?php else: ?>
        <span class="muted">(Tidak ada foto)</span>
    <?php endif; ?>

    <form method="POST">
        <button type="submit" name="confirm_delete">Ya, Hapus</button>
        <a href="index.php" class="btn-kembali">Kembali</a>
    </form>
</div>

</body>
</html>
