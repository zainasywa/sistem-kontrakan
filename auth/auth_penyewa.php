<?php
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'penyewa') {
    header('Location: ../login.php');
    exit;
}