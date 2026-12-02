<?php

session_start();

require_once "app/services/AuthService.php";

$error = "";

if (isset($_SESSION["username"])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    try {

        $auth = new AuthService();

        $user = $auth->login($username, $password);

        if ($user) {

            session_regenerate_id(true);
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

            $_SESSION["id_user"] = $user->getIdUser();
            $_SESSION["username"] = $user->getUsername();
            $_SESSION["full_name"] = $user->getFullName();
            $_SESSION["role"] = $user->getRole();

            header("Location: dashboard.php");
            exit;
        } else {

            $error = "Username atau password salah.";
        }
    } catch (Throwable $e) {

        error_log($e->getMessage());
        $error = "Terjadi kesalahan saat login. Silakan coba lagi.";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Restaurant</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card shadow">
                    <div class="card-body p-4">

                        <h3 class="text-center mb-4">
                            Restaurant Login
                        </h3>

                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">

                            <div class="mb-3">
                                <label>Username</label>
                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    required>
                            </div>

                            <button type="submit"
                                class="btn btn-primary w-100">
                                Login
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>