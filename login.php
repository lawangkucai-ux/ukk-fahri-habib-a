<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';

// Cek login
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password FROM user WHERE username = ?");
    if ($stmt === false) die("Gagal prepare query: " . $mysqli->error);

    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if ($password === $row['password']) { // password plain
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $username;
            header('Location: index.php');
            exit;
        }
    }

    $error = "Username atau password salah.";
    $stmt->close();
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login - Inventaris</title>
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
    height: 100vh;
}

.container {
    background: #F1F8E9;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(27, 94, 32, 0.25);
    padding: 40px;
    width: 100%;
    max-width: 400px;
    text-align: center;
    border: 2px solid #81C784;
}

h2 {
    color: #2E7D32;
    margin-bottom: 20px;
    font-size: 2em;
    text-shadow: 1px 1px 2px rgba(46,125,50,0.2);
}

.error {
    color: #1B5E20;
    background: #E8F5E9;
    border: 1px solid #C8E6C9;
    border-radius: 10px;
    padding: 10px;
    margin-bottom: 20px;
    font-weight: bold;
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
input[type="password"] {
    padding: 12px;
    margin-bottom: 15px;
    border: 2px solid #81C784;
    border-radius: 15px;
    font-size: 1em;
    outline: none;
    background: #E8F5E9;
    color: #1B5E20;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

input:focus {
    border-color: #2E7D32;
    box-shadow: 0 0 10px rgba(46,125,50,0.4);
}

button[type="submit"] {
    background: linear-gradient(45deg, #43A047, #66BB6A);
    color: white;
    border: none;
    border-radius: 25px;
    padding: 12px 20px;
    font-size: 1.1em;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
    box-shadow: 0 5px 15px rgba(27,94,32,0.3);
}

button[type="submit"]:hover {
    background: linear-gradient(45deg, #2E7D32, #43A047);
    transform: translateY(-2px);
}

@media (max-width: 480px) {
    .container {
        padding: 20px;
        margin: 20px;
    }

    h2 {
        font-size: 1.5em;
    }

    input[type="text"],
    input[type="password"] {
        padding: 10px;
    }

    button[type="submit"] {
        padding: 10px 15px;
    }
}
</style>
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>