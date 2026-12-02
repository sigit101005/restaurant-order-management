
<?php

require_once "../app/helpers/auth.php";
requireRole("admin");

require_once "../app/config/Database.php";

$database = new Database();
$conn = $database->connect();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    exit("ID menu tidak valid.");
}

$stmt = $conn->prepare(
    "SELECT * FROM menus WHERE id_menu = :id"
);
$stmt->execute(["id" => $id]);

$menu = $stmt->fetch();

if (!$menu) {
    http_response_code(404);
    exit("Menu tidak ditemukan.");
}

$categories = $conn->query(
    "SELECT * FROM categories ORDER BY category_name"
)->fetchAll();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $name = trim($_POST["menu_name"] ?? "");
    $category = filter_var(
        $_POST["id_category"] ?? "",
        FILTER_VALIDATE_INT
    );
    $description = trim($_POST["description"] ?? "");
    $price = $_POST["price"] ?? "";
    $stock = filter_var(
        $_POST["stock"] ?? "",
        FILTER_VALIDATE_INT
    );

    if (
        $name === "" ||
        !$category ||
        !is_numeric($price) ||
        (float)$price < 0 ||
        $stock === false ||
        $stock < 0
    ) {
        $error = "Periksa kembali data menu.";
    } else {

        $check = $conn->prepare(
            "SELECT id_category FROM categories
             WHERE id_category = :id"
        );

        $check->execute(["id" => $category]);

        if (!$check->fetch()) {
            $error = "Kategori tidak ditemukan.";
        } else {

            $sql = "UPDATE menus SET
                    id_category = :category,
                    menu_name = :name,
                    description = :description,
                    price = :price,
                    stock = :stock
                    WHERE id_menu = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                "category" => $category,
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "stock" => $stock,
                "id" => $id
            ]);

            header("Location: index.php");
            exit;
        }
    }

    $menu["menu_name"] = $name;
    $menu["id_category"] = $category;
    $menu["description"] = $description;
    $menu["price"] = $price;
    $menu["stock"] = $_POST["stock"] ?? "";
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">Edit Menu Restoran</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <div class="mb-3">
                <label class="form-label">Nama Menu</label>
                <input type="text" name="menu_name"
                       class="form-control"
                       value="<?= e($menu["menu_name"]) ?>"
                       maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>

                <select name="id_category" class="form-select" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category["id_category"] ?>"
                            <?= $menu["id_category"] == $category["id_category"] ? "selected" : "" ?>>
                            <?= e($category["category_name"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description"
                          class="form-control"><?= e($menu["description"]) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="price"
                       class="form-control"
                       value="<?= e($menu["price"]) ?>"
                       min="0" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stock"
                       class="form-control"
                       value="<?= e($menu["stock"]) ?>"
                       min="0" required>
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

</body>
</html>
