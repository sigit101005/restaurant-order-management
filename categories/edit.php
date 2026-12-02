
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

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$id_category = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id_category || $id_category < 1) {
    die("ID kategori tidak valid.");
}

$database = new Database();
$conn = $database->connect();

$stmt = $conn->prepare(
    "SELECT * FROM categories WHERE id_category = :id"
);

$stmt->execute(["id" => $id_category]);

$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    die("Kategori tidak ditemukan.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $category_name = trim($_POST["category_name"] ?? "");
    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token)) {
        $error = "Token keamanan tidak valid.";

    } elseif ($category_name === "" || strlen($category_name) > 100) {
        $error = "Nama kategori wajib diisi maksimal 100 karakter.";

    } else {

        try {

            $sql = "UPDATE categories
                    SET category_name = :name
                    WHERE id_category = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                "name" => $category_name,
                "id" => $id_category
            ]);

            header("Location: index.php?success=" . urlencode("Kategori berhasil diperbarui."));
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {
                $error = "Nama kategori sudah digunakan.";
            } else {
                error_log($e->getMessage());
                $error = "Terjadi kesalahan saat memperbarui kategori.";
            }

        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body p-4">

            <h2 class="mb-4">Edit Kategori</h2>

            <?php if ($error !== ""): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                <div class="mb-3">

                    <label class="form-label">
                        Nama Kategori
                    </label>

                    <input type="text"
                           name="category_name"
                           class="form-control"
                           maxlength="100"
                           value="<?= htmlspecialchars(
                               $_POST["category_name"] ?? $category["category_name"]
                           ) ?>"
                           required>

                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>
