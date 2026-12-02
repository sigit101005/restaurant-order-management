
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

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

// Admin tidak boleh menghapus akun sendiri
if ((int)$id === (int)$_SESSION["id_user"]) {
    header("Location: index.php?error=self");
    exit;
}

try {

    $database = new Database();
    $conn = $database->connect();

    $stmt = $conn->prepare(
        "DELETE FROM users WHERE id_user = :id"
    );

    $stmt->execute([
        "id" => $id
    ]);

    if ($stmt->rowCount() === 0) {
        header("Location: index.php?error=notfound");
        exit;
    }

    header("Location: index.php?success=deleted");
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    if ($e->getCode() === "23000") {
        header("Location: index.php?error=related");
        exit;
    }

    http_response_code(500);
    exit("Terjadi kesalahan database. Silakan coba kembali.");
}
