<?php
// login.php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'conn/db.php';
require 'includes/functions.php'; // untuk e()

// Jika sudah login, langsung redirect ke dashboard masing-masing
if (!empty($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    header('Location: ' . ($role === 'admin' ? 'admin/index.php' : 'penyewa/index.php'));
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Ambil user berdasarkan username
    $stmt = mysqli_prepare($conn, "SELECT id, password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $uid, $hash, $role);
    if (mysqli_stmt_fetch($stmt)) {
        if (password_verify($password, $hash)) {
            // sukses
            session_regenerate_id(true);
            $_SESSION['user_id'] = $uid;
            $_SESSION['role']    = $role;
            header('Location: ' . ($role === 'admin' ? 'admin/index.php' : 'penyewa/index.php'));
            exit;
        }
    }
    $err = 'Username atau password salah.';
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | Kontrakan Baba</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root {
      --black: #1a1a1a;
      --white: #ffffff;
      --gray-light: #e5e5e5;
    }
    .text-black { color: var(--black); }
    .bg-black { background-color: var(--black); }
    .bg-gray-light { background-color: var(--gray-light); }
    .border-gray-light { border-color: var(--gray-light); }
    .focus-ring-black:focus { outline: none; box-shadow: 0 0 0 3px var(--gray-light); }
    .hover\:bg-gray-light:hover { background-color: var(--gray-light); }
    .text-white { color: var(--white); }
    .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="bg-cover bg-center bg-no-repeat min-h-screen flex items-center justify-center font-sans relative" style="background-image: url('home.jpg');">
  <div class="absolute inset-0 bg-black/15 z-0"></div>
  <div class="relative z-10 w-full max-w-md p-8 bg-white/90 rounded-2xl shadow-2xl animate-fade-in border border-gray-light">
    <h2 class="text-3xl font-extrabold mb-6 text-center text-black">Login Kontrakan Baba</h2>
    <?php if ($err): ?>
      <div class="bg-red-100 text-red-700 p-3 rounded-lg text-sm text-center mb-4 border border-red-300">
        <?= e($err) ?>
      </div>
    <?php endif; ?>
    <form method="post" action="" class="space-y-5">
      <div>
        <label class="block text-sm mb-2 text-black">Username</label>
        <input
          type="text"
          name="username"
          required
          value="<?= e($_POST['username'] ?? '') ?>"
          class="w-full px-5 py-3 rounded-xl bg-white/70 border border-gray-light focus:ring-2 focus:ring-gray-light focus-ring-black transition-all duration-300"
        />
      </div>
      <div>
        <label class="block text-sm mb-2 text-black">Password</label>
        <input
          type="password"
          name="password"
          required
          class="w-full px-5 py-3 rounded-xl bg-white/70 border border-gray-light focus:ring-2 focus:ring-gray-light focus-ring-black transition-all duration-300"
        />
      </div>
      <button type="submit" class="w-full py-3 bg-black text-white rounded-full font-semibold hover:bg-gray-light hover:text-black transition duration-300 shadow-lg">
        Masuk
      </button>
    </form>
  </div>
</body>
</html>