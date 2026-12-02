
<?php

require_once "../app/helpers/auth.php";
requireRole("admin");

require_once "../app/config/Database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

verifyCsrf();

$id = filter_var(
    $_POST["id_user"] ?? "",
    FILTER_VALIDATE_INT
);

$fullName = trim($_POST["full_name"] ?? "");
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

if (
    $fullName === "" ||
    $username === "" ||
    strlen($fullName) > 100 ||
    strlen($username) > 50 ||
    strlen($password) > 4096 ||
    ($password !== "" && strlen($password) < 8) ||
    !in_array($role, ["admin", "cashier"], true) ||
    preg_match('/[\x00-\x20\x7f]/', $username)
) {
    header("Location: edit.php?id=" . $id);
    exit;
}

try {

    $database = new Database();
    $conn = $database->connect();

    // Pastikan pengguna tersedia
    $checkUser = $conn->prepare(
        "SELECT id_user FROM users WHERE id_user = :id"
    );

    $checkUser->execute(["id" => $id]);

    if (!$checkUser->fetch()) {
        header("Location: index.php");
        exit;
    }

    // Periksa username agar tidak digunakan pengguna lain
    $checkUsername = $conn->prepare(
        "SELECT id_user
         FROM users
         WHERE username = :username
         AND id_user != :id"
    );

    $checkUsername->execute([
        "username" => $username,
        "id" => $id
    ]);

    if ($checkUsername->fetch()) {
        header("Location: edit.php?id=" . $id . "&error=username");
        exit;
    }

    if ($password !== "") {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "UPDATE users
                SET full_name = :full_name,
                    username = :username,
                    password = :password,
                    role = :role
                WHERE id_user = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            "full_name" => $fullName,
            "username" => $username,
            "password" => $hashedPassword,
            "role" => $role,
            "id" => $id
        ]);

    } else {

        $sql = "UPDATE users
                SET full_name = :full_name,
                    username = :username,
                    role = :role
                WHERE id_user = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            "full_name" => $fullName,
            "username" => $username,
            "role" => $role,
            "id" => $id
        ]);
    }

    // Perbarui session jika admin mengedit akunnya sendiri
    if ((int)$id === (int)$_SESSION["id_user"]) {

        $_SESSION["full_name"] = $fullName;
        $_SESSION["username"] = $username;

        // Jika role sendiri diubah, akhiri session
        if ($role !== $_SESSION["role"]) {
            $_SESSION = [];
            session_destroy();

            header("Location: ../login.php");
            exit;
        }
    }

    header("Location: index.php?success=updated");
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    if ($e->getCode() === "23000") {
        header("Location: edit.php?id=" . $id . "&error=username");
        exit;
    }

    http_response_code(500);
    exit("Terjadi kesalahan database. Silakan coba kembali.");
}
