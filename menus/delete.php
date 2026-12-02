
<?php

require_once "../app/helpers/auth.php";
requireRole("admin");

require_once "../app/config/Database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method tidak diizinkan.");
}

verifyCsrf();

$id = filter_var(
    $_POST["id_menu"] ?? "",
    FILTER_VALIDATE_INT
);

if (!$id) {
    http_response_code(400);
    exit("ID menu tidak valid.");
}

$database = new Database();
$conn = $database->connect();

try {

    $stmt = $conn->prepare(
        "DELETE FROM menus WHERE id_menu = :id"
    );

    $stmt->execute(["id" => $id]);

    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(409);

    exit(
        "Menu tidak dapat dihapus karena mungkin sudah digunakan dalam pesanan."
    );
}
