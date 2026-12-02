
<?php

require_once "../app/helpers/auth.php";
requireRole("admin");

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$error = $_GET["error"] ?? "";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">Tambah Pengguna</h2>

        <?php if ($error === "empty"): ?>
            <div class="alert alert-danger">
                Semua kolom wajib diisi.
            </div>
        <?php elseif ($error === "username"): ?>
            <div class="alert alert-danger">
                Username sudah digunakan.
            </div>
        <?php elseif ($error === "invalid"): ?>
            <div class="alert alert-danger">
                Data yang dimasukkan tidak valid.
            </div>
        <?php endif; ?>

        <form action="store.php" method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text"
                       name="full_name"
                       class="form-control"
                       maxlength="100"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       maxlength="50"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       minlength="8"
                       required>
                <small class="text-muted">
                    Minimal 8 karakter.
                </small>
            </div>

            <div class="mb-4">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="cashier">Cashier</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Pengguna
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>
