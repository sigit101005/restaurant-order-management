
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa apakah pengguna sudah login
function requireLogin()
{
    if (
        !isset($_SESSION["id_user"]) ||
        !isset($_SESSION["username"]) ||
        !isset($_SESSION["role"])
    ) {
        header("Location: /restaurant-order-management/login.php");
        exit;
    }
}

// Memeriksa hak akses berdasarkan role
function requireRole($role)
{
    requireLogin();

    if ($_SESSION["role"] !== $role) {
        http_response_code(403);
        exit("403 Forbidden: Anda tidak memiliki hak akses.");
    }
}

// Membuat CSRF token
function csrfToken()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

// Memvalidasi CSRF token
function verifyCsrf()
{
    $token = $_POST["csrf_token"] ?? "";

    if (
        !is_string($token) ||
        empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        http_response_code(403);
        exit("Permintaan tidak valid.");
    }
}
