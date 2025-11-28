<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// ambil data lama
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id_barang = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die("Barang tidak ditemukan");

$error = "";

// kalau tombol update ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama_barang']);
    $jenis = trim($_POST['jenis_barang']);
    $kode  = trim($_POST['kode_barang']);
    $jumlah = (int)$_POST['jumlah'];
    $tanggal = $_POST['tanggal_masuk'];

    $stmt = $mysqli->prepare("UPDATE barang SET 
        nama_barang = ?, 
        jenis_barang = ?, 
        kode_barang = ?, 
        jumlah = ?, 
        tanggal_masuk = ?
        WHERE id_barang = ?");
    $stmt->bind_param("sssisi", $nama, $jenis, $kode, $jumlah, $tanggal, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal update: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Barang</title>

<style>
body {
    background: linear-gradient(135deg, #a5d6a7 0%, #66bb6a 100%);
    font-family: 'Comic Sans MS', cursive, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

.card {
    width: 420px;
    background: rgba(240, 255, 240, 0.95);
    padding: 25px;
    border-radius: 15px;
    border: 2px solid #81c784;
    box-shadow: 0 10px 25px rgba(0, 100, 0, 0.2);
}

h2 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 20px;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.15);
}

label {
    font-weight: bold;
    color: #2e7d32;
}

input {
    width: 100%;
    padding: 10px;
    border: 2px solid #81c784;
    border-radius: 10px;
    margin-bottom: 15px;
    background: #e8f5e9;
    color: #1b5e20;
    font-size: 1em;
}

input:focus {
    outline: none;
    border-color: #4caf50;
    box-shadow: 0 0 5px #4caf50;
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    background: linear-gradient(45deg, #43a047, #66bb6a);
    color: white;
    font-weight: bold;
    border-radius: 10px;
    cursor: pointer;
    margin-top: 5px;
    transition: 0.3s ease;
}

button:hover {
    background: linear-gradient(45deg, #2e7d32, #43a047);
    transform: translateY(-2px);
}

button:nth-of-type(2) {
    background: linear-gradient(45deg, #aed581, #c5e1a5);
    color: #1b5e20;
}

button:nth-of-type(2):hover {
    background: linear-gradient(45deg, #9ccc65, #aed581);
    transform: translateY(-2px);
}

.error {
    background: #c8e6c9;
    padding: 10px;
    border-radius: 8px;
    color: #1b5e20;
    border: 1px solid #66bb6a;
    margin-bottom: 15px;
}
</style>
</head>
<body>

<div class="card">
    <h2>Edit Barang</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" required
        value="<?= htmlspecialchars($data['nama_barang']) ?>">

        <label>Jenis Barang</label>
        <input type="text" name="jenis_barang" required
        value="<?= htmlspecialchars($data['jenis_barang']) ?>">

        <label>Kode Barang</label>
        <input type="text" name="kode_barang" required
        value="<?= htmlspecialchars($data['kode_barang']) ?>">

        <label>Jumlah</label>
        <input type="number" name="jumlah" required
        value="<?= $data['jumlah'] ?>">

        <label>Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" required
        value="<?= $data['tanggal_masuk'] ?>">

        <button type="submit">Update</button>
        <button type="button" onclick="window.location.href='index.php'">Kembali</button>
    </form>
</div>

</body>
</html>
