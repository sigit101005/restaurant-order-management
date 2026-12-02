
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

$database = new Database();
$conn = $database->connect();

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

            $sql = "INSERT INTO categories (category_name)
                    VALUES (:category_name)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                "category_name" => $category_name
            ]);

            header("Location: index.php?success=" . urlencode("Kategori berhasil ditambahkan."));
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {
                $error = "Nama kategori sudah digunakan.";
            } else {
                error_log($e->getMessage());
                $error = "Terjadi kesalahan saat menyimpan kategori.";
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

    <title>Tambah Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body p-4">

            <h2 class="mb-4">Tambah Kategori</h2>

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
                           value="<?= htmlspecialchars($_POST["category_name"] ?? "") ?>"
                           placeholder="Contoh: Makanan"
                           required>

                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Kategori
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
