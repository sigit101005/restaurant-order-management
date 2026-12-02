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

$id = filter_var(
    $_GET["id"] ?? "",
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT id_user, full_name, username, role
     FROM users
     WHERE id_user = :id"
);

$stmt->execute(["id" => $id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: index.php");
    exit;
}

// Mengambil pesan error
$error = $_GET["error"] ?? "";

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Pengguna</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow p-4">

            <h2 class="mb-4">Edit Pengguna</h2>

            <?php if ($error === "username"): ?>
                <div class="alert alert-danger">
                    Username sudah digunakan pengguna lain.
                </div>
            <?php endif; ?>

            <form action="update.php" method="POST">

                <input type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>">

                <input type="hidden"
                    name="id_user"
                    value="<?= (int)$user["id_user"] ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>

                    <input type="text"
                        name="full_name"
                        class="form-control"
                        maxlength="100"
                        value="<?= e($user["full_name"]) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>

                    <input type="text"
                        name="username"
                        class="form-control"
                        maxlength="50"
                        value="<?= e($user["username"]) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>

                    <input type="password"
                        name="password"
                        class="form-control"
                        minlength="8">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengubah password.
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Role</label>

                    <select name="role" class="form-select" required>

                        <option value="admin"
                            <?= $user["role"] === "admin" ? "selected" : "" ?>>
                            Admin
                        </option>

                        <option value="cashier"
                            <?= $user["role"] === "cashier" ? "selected" : "" ?>>
                            Cashier
                        </option>

                    </select>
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