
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

$database = new Database();
$conn = $database->connect();

$sql = "SELECT
            c.id_category,
            c.category_name,
            COUNT(m.id_menu) AS total_menu
        FROM categories c
        LEFT JOIN menus m
            ON c.id_category = m.id_category
        GROUP BY c.id_category, c.category_name
        ORDER BY c.id_category DESC";

$stmt = $conn->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body p-4">

            <h2 class="mb-4">Manajemen Kategori</h2>

            <?php if (isset($_GET["success"])): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($_GET["success"]) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET["error"])): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($_GET["error"]) ?>
                </div>
            <?php endif; ?>

            <a href="create.php" class="btn btn-primary mb-3">
                + Tambah Kategori
            </a>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Menu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($categories) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($categories as $category): ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($category["category_name"]) ?>
                                </td>

                                <td>
                                    <?= (int) $category["total_menu"] ?>
                                </td>

                                <td>

                                    <a href="edit.php?id=<?= (int) $category["id_category"] ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="delete.php"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                        <input type="hidden"
                                               name="id_category"
                                               value="<?= (int) $category["id_category"] ?>">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada kategori.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <a href="../dashboard.php" class="btn btn-secondary w-100">
                Kembali ke Dashboard
            </a>

        </div>

    </div>

</div>

</body>
</html>
