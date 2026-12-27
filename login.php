<?php
require_once "koneksi.php";
if (session_status() === PHP_SESSION_NONE) session_start();

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $akun = $stmt->fetch();

    // Mendukung password_hash() dan password lama dari file SQL.
    $valid = $akun && (
        password_verify($password, $akun["password"]) ||
        hash_equals((string)$akun["password"], (string)$password)
    );

    if ($valid) {
        // Jika password masih berupa teks biasa, ubah menjadi hash.
        if (!password_get_info($akun["password"])["algo"]) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $up = $pdo->prepare("UPDATE users SET password=? WHERE id_user=?");
            $up->execute([$hash, $akun["id_user"]]);
        }
        session_regenerate_id(true);
        $_SESSION["id_user"] = $akun["id_user"];
        $_SESSION["username"] = $akun["username"];
        $_SESSION["role"] = $akun["role"];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Bengkel</title>
<style>
body{font-family:Arial;background:#eef2f7;display:grid;place-items:center;min-height:100vh;margin:0}
.card{background:white;padding:28px;border-radius:12px;width:min(350px,90%);box-shadow:0 5px 22px #0002}
input,button{box-sizing:border-box;width:100%;padding:12px;margin:8px 0;border:1px solid #ccd2dc;border-radius:7px}
button{background:#1769aa;color:white;border:0;cursor:pointer;font-weight:bold}
.error{color:#b00020}
</style></head><body>
<div class="card"><h2>Login Sistem Bengkel</h2>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
<label>Username</label><input name="username" required autofocus>
<label>Password</label><input type="password" name="password" required>
<button type="submit">Masuk</button>
</form></div></body></html>
