
<?php

session_start();

require_once __DIR__ . "/../app/config/Database.php";

if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION["role"] !== "admin") {
    die("Anda tidak memiliki akses.");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id_category = filter_input(INPUT_POST, "id_category", FILTER_VALIDATE_INT);
$token = $_POST["csrf_token"] ?? "";

if (!$id_category || $id_category < 1) {
    header("Location: index.php?error=" . urlencode("ID kategori tidak valid."));
    exit;
}

if (
    empty($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $token)
) {
    die("Token keamanan tidak valid.");
}

$database = new Database();
$conn = $database->connect();

try {

    $sql = "DELETE FROM categories
            WHERE id_category = :id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        "id" => $id_category
    ]);

    if ($stmt->rowCount() === 0) {
        throw new Exception("Kategori tidak ditemukan.");
    }

    header("Location: index.php?success=" . urlencode("Kategori berhasil dihapus."));
    exit;

} catch (PDOException $e) {

    if ($e->getCode() === "23000") {

        header("Location: index.php?error=" . urlencode(
            "Kategori tidak dapat dihapus karena masih digunakan oleh menu."
        ));
        exit;

    }

    error_log($e->getMessage());

    header("Location: index.php?error=" . urlencode("Terjadi kesalahan saat menghapus kategori."));
    exit;

} catch (Exception $e) {

    header("Location: index.php?error=" . urlencode($e->getMessage()));
    exit;

}
