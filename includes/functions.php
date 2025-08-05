<?php
function redirect($url) {
    header("Location: $url");
    exit;
}
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>