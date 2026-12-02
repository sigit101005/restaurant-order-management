
<?php

require_once "../app/helpers/auth.php";
requireLogin();

require_once "../app/config/Database.php";

$database = new Database();
$conn = $database->connect();

$sql = "SELECT
            menus.id_menu,
            menus.menu_name,
            menus.description,
            menus.price,
            menus.stock,
            categories.category_name
        FROM menus
        INNER JOIN categories
        ON menus.id_category = categories.id_category
        ORDER BY menus.id_menu DESC";

$stmt = $conn->query($sql);
$menus = $stmt->fetchAll();

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manajemen Menu Restoran</h2>

            <?php if ($_SESSION["role"] === "admin"): ?>
                <a href="create.php" class="btn btn-primary">
                    + Tambah Menu
                </a>
            <?php endif; ?>
        </div>

        <p>
            Login sebagai:
            <strong><?= e($_SESSION["full_name"]) ?></strong>
            (<?= e($_SESSION["role"]) ?>)
        </p>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <?php if ($_SESSION["role"] === "admin"): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($menus) > 0): ?>

                    <?php foreach ($menus as $index => $menu): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= e($menu["menu_name"]) ?></td>
                            <td><?= e($menu["category_name"]) ?></td>
                            <td>Rp <?= number_format($menu["price"], 0, ",", ".") ?></td>
                            <td><?= e($menu["stock"]) ?></td>

                            <?php if ($_SESSION["role"] === "admin"): ?>
                                <td>
                                    <a href="edit.php?id=<?= (int)$menu["id_menu"] ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="delete.php"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                        <input type="hidden" name="id_menu"
                                               value="<?= (int)$menu["id_menu"] ?>">

                                        <input type="hidden" name="csrf_token"
                                               value="<?= e(csrfToken()) ?>">

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            <?php endif; ?>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="<?= $_SESSION["role"] === "admin" ? 6 : 5 ?>"
                            class="text-center">
                            Belum ada data menu.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

        <a href="../dashboard.php" class="btn btn-secondary">
            Kembali ke Dashboard
        </a>

    </div>

</div>

</body>
</html>
