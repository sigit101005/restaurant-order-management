
<?php

require_once "../app/helpers/auth.php";
requireRole("admin");

require_once "../app/config/Database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

verifyCsrf();

$fullName = trim($_POST["full_name"] ?? "");
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";

if (
    $fullName === "" ||
    $username === "" ||
    $password === "" ||
    $role === ""
) {
    header("Location: create.php?error=empty");
    exit;
}

if (
    strlen($fullName) > 100 ||
    strlen($username) > 50 ||
    strlen($password) < 8 ||
    strlen($password) > 4096 ||
    !in_array($role, ["admin", "cashier"], true) ||
    preg_match('/[\x00-\x20\x7f]/', $username)
) {
    header("Location: create.php?error=invalid");
    exit;
}

try {

    $database = new Database();
    $conn = $database->connect();

    // Periksa apakah username sudah digunakan
    $check = $conn->prepare(
        "SELECT id_user FROM users
         WHERE username = :username
         LIMIT 1"
    );

    $check->execute([
        "username" => $username
    ]);

    if ($check->fetch()) {
        header("Location: create.php?error=username");
        exit;
    }

    // Enkripsi password
    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Simpan pengguna
    $sql = "INSERT INTO users
            (full_name, username, password, role)
            VALUES
            (:full_name, :username, :password, :role)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        "full_name" => $fullName,
        "username" => $username,
        "password" => $hashedPassword,
        "role" => $role
    ]);

    header("Location: index.php?success=1");
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    // Menangani username duplikat jika terjadi bersamaan
    if ($e->getCode() === "23000") {
        header("Location: create.php?error=username");
        exit;
    }

    http_response_code(500);
    exit("Terjadi kesalahan database. Silakan coba kembali.");
}
