
<?php

require_once "../app/helpers/auth.php";
requireLogin();

require_once "../app/config/Database.php";

$database = new Database();
$conn = $database->connect();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SESSION["role"] === "admin") {

    $sql = "SELECT orders.*, users.full_name
            FROM orders
            INNER JOIN users
            ON orders.id_user = users.id_user
            ORDER BY orders.created_at DESC";

    $stmt = $conn->query($sql);

} else {

    $sql = "SELECT orders.*, users.full_name
            FROM orders
            INNER JOIN users
            ON orders.id_user = users.id_user
            WHERE orders.id_user = :id_user
            ORDER BY orders.created_at DESC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        "id_user" => $_SESSION["id_user"]
    ]);
}

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Pesanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>Daftar Pesanan</h2>

            <?php if ($_SESSION["role"] === "cashier"): ?>
                <a href="create.php" class="btn btn-primary">
                    + Buat Pesanan
                </a>
            <?php endif; ?>

        </div>

        <?php if (isset($_GET["success"])): ?>
            <div class="alert alert-success">
                Pesanan berhasil disimpan dan stok berhasil diperbarui.
            </div>
        <?php endif; ?>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($orders) > 0): ?>

                    <?php foreach ($orders as $i => $order): ?>

                        <tr>

                            <td><?= $i + 1 ?></td>

                            <td><?= e($order["order_code"]) ?></td>

                            <td><?= e($order["customer_name"]) ?></td>

                            <td><?= e($order["full_name"]) ?></td>

                            <td>
                                Rp <?= number_format(
                                    $order["total_amount"], 0, ",", "."
                                ) ?>
                            </td>

                            <td>
                                <span class="badge bg-warning text-dark">
                                    <?= e($order["status"]) ?>
                                </span>
                            </td>

                            <td><?= e($order["created_at"]) ?></td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada pesanan.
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
