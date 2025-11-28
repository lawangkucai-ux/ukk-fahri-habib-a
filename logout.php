<?php
// logout.php
session_start();

// Jika tombol "Iya" diklik, hapus session dan logout
if (isset($_GET['action']) && $_GET['action'] === 'yes') {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!-- CSS -->
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        /* Background hijau gemoi */
        background: linear-gradient(135deg, #6fcf97, #27ae60);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .logout-box {
        background: white;
        padding: 25px 35px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        text-align: center;
        max-width: 360px;
        animation: fadeIn 0.6s ease;
    }

    h2 {
        color: #27ae60; /* hijau senada */
        font-weight: bold;
        margin-bottom: 20px;
    }

    p {
        margin: 0 0 20px 0;
        font-size: 14px;
        color: #555;
    }

    .btn {
        padding: 10px 20px;
        margin: 5px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        display: inline-block;
        cursor: pointer;
    }

    .btn-yes {
        background-color: #2ecc71; /* hijau gemoi */
        color: white;
    }

    .btn-no {
        background-color: #e74c3c; /* merah */
        color: white;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="logout-box">
    <h2>Apakah Anda yakin ingin logout?</h2>
    <p>Pilih "Iya" untuk keluar atau "Tidak" untuk kembali.</p>
    <a href="?action=yes" class="btn btn-yes">Iya</a>
    <a href="dashboard.php" class="btn btn-no">Tidak</a>
</div>
