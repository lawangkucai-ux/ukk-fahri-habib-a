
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

$nama_barang = preg_replace('/^www\.?/i', '', trim($data['nama_barang']));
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
    } elseif ($jumlah > $tersedia) {
        $error = "Jumlah melebihi stok tersedia.";
    } else {
        $stmt = $mysqli->prepare("
            INSERT INTO transaksi (barang_id, peminjaman, jenis, jumlah, catatan, tanggal)
            VALUES (?, ?, 'pinjam', ?, ?, ?)
        ");
        $stmt->bind_param('isiss', $id, $peminjam, $jumlah, $catatan, $tanggal);

        if ($stmt->execute()) {
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = tersedia - ? WHERE id_barang = ?");
            $stmt2->bind_param('ii', $jumlah, $id);
            $stmt2->execute();
            $success = "Barang berhasil dipinjam.";
            $tersedia -= $jumlah;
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
<title>Pinjam Barang</title>
<style>
/* RESET */
* { margin:0; padding:0; box-sizing:border-box; }

/* BODY – tema hijau */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #A5D6A7 0%, #66BB6A 100%);
    color: #1B5E20;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

/* Card container */
body > * {
    background: #E8F5E9;
    border-radius: 18px;
    box-shadow: 0 10px 25px rgba(27, 94, 32, 0.2);
    padding: 35px;
    width: 100%;
    max-width: 520px;
    text-align: center;
    border: 2px solid #81C784;
}

/* Judul */
h2 {
    color: #2E7D32;
    font-size: 2em;
    margin-bottom: 18px;
    text-shadow: 1px 1px 2px rgba(46,125,50,0.2);
}

/* Pesan error */
p[style*="color:red"] {
    color: #b71c1c;
    background: #ffcdd2;
    border: 1px solid #ef9a9a;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Pesan sukses */
p[style*="color:green"] {
    color: #1B5E20;
    background: #C8E6C9;
    border: 1px solid #81C784;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Stok tersedia */
p {
    color: #2E7D32;
    font-size: 1.1em;
    margin-bottom: 20px;
}

/* Form */
form { display:flex; flex-direction:column; }
label {
    font-weight:bold;
    color: #2E7D32;
    margin-bottom:5px;
    text-align:left;
}

/* Input & textarea */
input[type="text"],
input[type="number"],
input[type="date"],
textarea {
    padding:12px;
    margin-bottom:15px;
    border:2px solid #81C784;
    border-radius:12px;
    font-size:1em;
    background:#E8F5E9;
    outline:none;
    transition: all 0.3s ease;
    color:#1B5E20;
}

input:focus,
textarea:focus {
    border-color:#2E7D32;
    box-shadow:0 0 10px rgba(46,125,50,0.4);
    background:#C8E6C9;
}

textarea { resize:vertical; min-height:80px; }

/* Buttons */
button[type="submit"],
button[type="button"] {
    background: linear-gradient(45deg, #66BB6A, #43A047);
    color:white;
    border:none;
    border-radius:25px;
    padding:12px 20px;
    font-size:1.1em;
    font-weight:bold;
    cursor:pointer;
    margin:5px 0;
    box-shadow:0 5px 15px rgba(27,94,32,0.3);
    transition: all 0.3s ease;
}

button:hover {
    background: linear-gradient(45deg, #2E7D32, #388E3C);
    transform: translateY(-2px);
}

button:active { transform: translateY(0); }

/* Mobile */
@media (max-width:480px) {
    body > * { padding:20px; }
}
</style>
</head>
<body>

<h2>Pinjam Barang <?= htmlspecialchars($nama_barang) ?></h2>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
<?php if ($success) echo "<p style='color:green'>$success</p>"; ?>

<p>Stok tersedia: <?= $tersedia ?></p>

<form method="post">
    <label>Nama Peminjam</label>
    <input type="text" name="peminjam" required value="<?= htmlspecialchars($_POST['peminjam'] ?? '') ?>">

    <label>Jumlah</label>
    <input type="number" name="jumlah" min="1" <?= $tersedia>0?"max='$tersedia'":"" ?> required value="<?= htmlspecialchars($_POST['jumlah'] ?? 1) ?>">

    <label>Catatan</label>
    <textarea name="catatan"><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>

    <label>Tanggal Pinjam</label>
    <input type="date" name="tanggal" required value="<?= htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')) ?>">

    <button type="submit">Pinjam</button>
    <button type="button" onclick="window.location.href='index.php'">Kembali</button>
</form>

</body>
</html>
