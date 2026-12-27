<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function wajib_login(): void {
    if (empty($_SESSION['id_user'])) {
        header("Location: login.php");
        exit;
    }
}
function wajib_admin(): void {
    wajib_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit("Akses hanya untuk admin.");
    }
}
