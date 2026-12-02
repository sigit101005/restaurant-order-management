<?php

session_start();

require_once __DIR__ . "/../app/config/Database.php";

if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}

$database = new Database();
$conn = $database->connect();

// Mengambil pesanan yang belum dibayar
$sql = "SELECT
            o.id_order,
            o.order_code,
            o.customer_name,
            o.total_amount,
            o.status,
            o.created_at,
            u.full_name
        FROM orders o
        JOIN users u ON o.id_user = u.id_user
        WHERE o.status = 'pending'
        ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mengambil hasil pembayaran dari session
$payment_result = $_SESSION["payment_result"] ?? null;

// Menghapus session agar notifikasi hanya muncul sekali
unset($_SESSION["payment_result"]);

function rupiah($nominal)
{
    return "Rp " . number_format($nominal, 0, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Pembayaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">
            <div class="card-body p-4">

                <h2 class="mb-4">Daftar Pembayaran</h2>

                <a href="history.php" class="btn btn-success">
                    Riwayat Pembayaran
                </a>

                <?php if ($payment_result): ?>

                    <div class="alert alert-success">

                        <h5 class="alert-heading">
                            Pembayaran Berhasil!
                        </h5>

                        <p>
                            Pesanan
                            <strong>
                                <?= htmlspecialchars($payment_result["order_code"]) ?>
                            </strong>
                            berhasil dibayar.
                        </p>

                        <hr>

                        <div class="row mb-2">
                            <div class="col-6">Metode Pembayaran</div>
                            <div class="col-6 fw-bold">
                                <?= strtoupper(htmlspecialchars($payment_result["payment_method"])) ?>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6">Total Tagihan</div>
                            <div class="col-6 fw-bold">
                                <?= rupiah($payment_result["total"]) ?>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6">Uang Dibayarkan</div>
                            <div class="col-6 fw-bold">
                                <?= rupiah($payment_result["amount_paid"]) ?>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6">Uang Kembalian</div>
                            <div class="col-6 fw-bold text-success fs-5">
                                <?= rupiah($payment_result["change_amount"]) ?>
                            </div>
                        </div>

                        <hr>

                        <strong>
                            Status pesanan: COMPLETED
                        </strong>

                    </div>

                <?php elseif (isset($_GET["success"])): ?>

                    <div class="alert alert-success">
                        Pembayaran berhasil disimpan.
                        Status pesanan telah diperbarui menjadi Completed.
                    </div>

                <?php endif; ?>

                <p>
                    Login sebagai:
                    <strong>
                        <?= htmlspecialchars($_SESSION["full_name"]) ?>
                    </strong>
                </p>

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
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($orders) > 0): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($orders as $order): ?>

                                    <tr>
                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= htmlspecialchars($order["order_code"]) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($order["customer_name"]) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($order["full_name"]) ?>
                                        </td>

                                        <td>
                                            <?= rupiah($order["total_amount"]) ?>
                                        </td>

                                        <td>
                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>
                                        </td>

                                        <td>
                                            <a href="create.php?id=<?= (int) $order["id_order"] ?>"
                                                class="btn btn-primary btn-sm">
                                                Proses Pembayaran
                                            </a>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center">
                                        Tidak ada pesanan yang menunggu pembayaran.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <a href="../dashboard.php"
                    class="btn btn-secondary w-100">
                    Kembali ke Dashboard
                </a>

            </div>
        </div>

    </div>

</body>

</html>