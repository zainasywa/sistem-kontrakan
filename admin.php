<?php
require 'includes/db.php';

// Cek apakah admin sudah ada
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'");
if ($stmt->fetchColumn() > 0) {
    header("Location: login.php");
    exit;
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute([$nama, $username, $password]);

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Admin | Kontrakan Baba</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f0f0f; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen text-white font-sans">
    <form method="post" class="bg-[#1a1a1a] p-8 rounded-2xl w-full max-w-md shadow-2xl">
        <h2 class="text-2xl font-bold mb-6 text-center">Buat Akun Admin Pertama</h2>

        <label class="block text-sm mb-1">Nama Lengkap</label>
        <input type="text" name="nama" required class="w-full mb-4 p-2 rounded bg-[#2a2a2a] border border-gray-700">

        <label class="block text-sm mb-1">Username</label>
        <input type="text" name="username" required class="w-full mb-4 p-2 rounded bg-[#2a2a2a] border border-gray-700">

        <label class="block text-sm mb-1">Password</label>
        <input type="password" name="password" required class="w-full mb-6 p-2 rounded bg-[#2a2a2a] border border-gray-700">

        <button type="submit" class="w-full bg-white text-black py-2 rounded-lg hover:scale-105 transition-all">Buat Admin</button>
    </form>
</body>
</html>