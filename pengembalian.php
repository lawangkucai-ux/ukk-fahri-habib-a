
<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id_barang = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die("Barang tidak ditemukan.");

// Bersihkan nama barang
$nama_barang = trim($data['nama_barang']);
$nama_barang = preg_replace('/^(www|ff)\.?/i', '', $nama_barang);
$nama_barang = str_replace(':', '', $nama_barang);

$tersedia = (int)$data['tersedia'];
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peminjam = trim($_POST['peminjam']);
    $jumlah   = (int)$_POST['jumlah'];
    $catatan  = trim($_POST['catatan']);
    $tanggal  = trim($_POST['tanggal']);

    if ($peminjam === '' || $jumlah <= 0 || $tanggal === '') {
        $error = "Isi semua data dengan benar.";
    } else {
        $stmt = $mysqli->prepare("
            INSERT INTO transaksi (barang_id, peminjaman, jenis, jumlah, catatan, tanggal)
            VALUES (?, ?, 'kembali', ?, ?, ?)
        ");
        $stmt->bind_param('isiss', $id, $peminjam, $jumlah, $catatan, $tanggal);

        if ($stmt->execute()) {
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = tersedia + ? WHERE id_barang = ?");
            $stmt2->bind_param('ii', $jumlah, $id);
            $stmt2->execute();
            $success = "Barang berhasil dikembalikan.";
            $tersedia += $jumlah;
        } else {
            $error = "Gagal menyimpan transaksi: " . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kembalikan Barang</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #66BB6A 0%, #43A047 100%);
        color: #1B5E20;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    body > * {
        background: #F1F8E9;
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(27, 94, 32, 0.25);
        padding: 40px;
        width: 100%;
        max-width: 500px;
        text-align: center;
        border: 2px solid #81C784;
    }

    h2 {
        color: #2E7D32;
        margin-bottom: 20px;
        font-size: 2em;
        text-shadow: 1px 1px 2px rgba(27,94,32,0.2);
    }

    p[style*="color:red"] {
        color: #C62828;
        background: #FFEBEE;
        border: 1px solid #FFCDD2;
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 20px;
        font-weight: bold;
    }

    p[style*="color:green"] {
        color: #1B5E20;
        background: #E8F5E9;
        border: 1px solid #C8E6C9;
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 20px;
        font-weight: bold;
    }

    p {
        color: #33691E;
        margin-bottom: 20px;
        font-size: 1.1em;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        color: #2E7D32;
        margin-bottom: 5px;
        font-weight: bold;
        text-align: left;
    }

    input[type="text"],
    input[type="number"],
    input[type="date"],
    textarea {
        padding: 12px;
        margin-bottom: 15px;
        border: 2px solid #81C784;
        background: #E8F5E9;
        border-radius: 12px;
        font-size: 1em;
        outline: none;
        transition: .2s ease;
        color: #1B5E20;
    }

    input:focus,
    textarea:focus {
        border-color: #2E7D32;
        box-shadow: 0 0 8px rgba(46,125,50,0.5);
    }

    textarea {
        resize: vertical;
        min-height: 80px;
    }

    button {
        background: linear-gradient(45deg, #43A047, #66BB6A);
        color: white;
        border: none;
        border-radius: 25px;
        padding: 12px 20px;
        font-size: 1.1em;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s ease;
        margin: 5px 0;
        box-shadow: 0 5px 15px rgba(27,94,32,0.3);
    }

    button:hover {
        background: linear-gradient(45deg, #2E7D32, #43A047);
        transform: translateY(-2px);
    }

    @media (max-width: 480px) {
        body > * {
            padding: 20px;
            margin: 10px;
        }
        h2 { font-size: 1.6em; }
    }
</style>

</head>
<body>

<h2>Kembalikan Barang <?= htmlspecialchars($nama_barang) ?></h2>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
<?php if ($success) echo "<p style='color:green'>$success</p>"; ?>

<p>Stok tersedia: <?= $tersedia ?></p>

<form method="post">
    <label>Nama Peminjam</label>
    <input type="text" name="peminjam" value="<?= htmlspecialchars($_POST['peminjam'] ?? '') ?>" required>

    <label>Jumlah</label>
    <input type="number" name="jumlah" value="<?= htmlspecialchars($_POST['jumlah'] ?? 1) ?>" min="1" required>

    <label>Catatan</label>
    <textarea name="catatan"><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>

    <label>Tanggal Kembali</label>
    <input type="date" name="tanggal" value="<?= htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')) ?>" required>

    <button type="submit">Kembalikan</button>
    <button type="button" onclick="window.location.href='index.php'">Kembali</button>
</form>

</body>
</html>
