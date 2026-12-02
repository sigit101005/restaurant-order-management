<?php

require_once "../app/helpers/auth.php";
requireRole("admin");

require_once "../app/config/Database.php";

$database = new Database();
$conn = $database->connect();

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$sql = "SELECT id_user, full_name, username, role, created_at
        FROM users
        ORDER BY created_at DESC";

$stmt = $conn->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Pengguna</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Manajemen Pengguna</h2>

                <a href="create.php" class="btn btn-primary">
                    + Tambah Pengguna
                </a>

            </div>

            <?php if (isset($_GET["success"])): ?>

                <div class="alert alert-success">
                    <?php if ($_GET["success"] === "deleted"): ?>
                        Pengguna berhasil dihapus.
                    <?php elseif ($_GET["success"] === "updated"): ?>
                        Data pengguna berhasil diperbarui.
                    <?php else: ?>
                        Operasi pengguna berhasil dilakukan.
                    <?php endif; ?>
                </div>

            <?php endif; ?>


            <?php if (isset($_GET["error"])): ?>

                <?php if ($_GET["error"] === "related"): ?>

                    <div class="alert alert-danger">
                        Pengguna tidak dapat dihapus karena masih memiliki riwayat transaksi.
                    </div>

                <?php elseif ($_GET["error"] === "self"): ?>

                    <div class="alert alert-danger">
                        Anda tidak dapat menghapus akun sendiri.
                    </div>

                <?php elseif ($_GET["error"] === "notfound"): ?>

                    <div class="alert alert-warning">
                        Pengguna tidak ditemukan.
                    </div>

                <?php endif; ?>

            <?php endif; ?>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($users) > 0): ?>

                            <?php foreach ($users as $i => $user): ?>

                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= e($user["full_name"]) ?></td>
                                    <td><?= e($user["username"]) ?></td>
                                    <td>
                                        <span class="badge <?= $user["role"] === "admin" ? "bg-primary" : "bg-success" ?>">
                                            <?= e($user["role"]) ?>
                                        </span>
                                    </td>
                                    <td><?= e($user["created_at"]) ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= (int)$user["id_user"] ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>
                                        <?php if ((int)$user["id_user"] !== (int)$_SESSION["id_user"]): ?>
                                            <form action="delete.php" method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                                <input type="hidden" name="csrf_token"
                                                    value="<?= e(csrfToken()) ?>">

                                                <input type="hidden" name="id_user"
                                                    value="<?= (int)$user["id_user"] ?>">

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada pengguna.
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