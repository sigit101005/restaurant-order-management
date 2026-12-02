<?php

session_start();

require_once __DIR__ . "/../app/config/Database.php";

if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}

$database = new Database();
$conn = $database->connect();

// Mengambil seluruh riwayat pembayaran
$sql = "SELECT
            p.id_payment,
            p.payment_method,
            p.amount_paid,
            p.change_amount,
            p.payment_status,
            p.paid_at,
            o.order_code,
            o.customer_name,
            o.total_amount,
            u.full_name
        FROM payments p
        JOIN orders o ON p.id_order = o.id_order
        JOIN users u ON o.id_user = u.id_user
        ORDER BY p.paid_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

function rupiah($amount)
{
    return "Rp " . number_format((float) $amount, 0, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pembayaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h2>Riwayat Pembayaran</h2>

                    <span class="badge bg-primary">
                        Total Transaksi: <?= count($payments) ?>
                    </span>

                </div>

                <p>
                    Login sebagai:
                    <strong>
                        <?= htmlspecialchars($_SESSION["full_name"]) ?>
                    </strong>
                </p>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark">

                            <tr>
                                <th>No</th>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Metode</th>
                                <th>Total Tagihan</th>
                                <th>Dibayarkan</th>
                                <th>Kembalian</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (count($payments) > 0): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($payments as $payment): ?>

                                    <tr>

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= htmlspecialchars($payment["order_code"]) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($payment["customer_name"]) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($payment["full_name"]) ?>
                                        </td>

                                        <td>
                                            <?= strtoupper(htmlspecialchars($payment["payment_method"])) ?>
                                        </td>

                                        <td>
                                            <?= rupiah($payment["total_amount"]) ?>
                                        </td>

                                        <td>
                                            <?= rupiah($payment["amount_paid"]) ?>
                                        </td>

                                        <td>
                                            <strong class="text-success">
                                                <?= rupiah($payment["change_amount"]) ?>
                                            </strong>
                                        </td>

                                        <td>

                                            <?php if ($payment["payment_status"] === "paid"): ?>

                                                <span class="badge bg-success">
                                                    Paid
                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-danger">
                                                    Refunded
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <td>
                                            <?= date(
                                                "d-m-Y H:i:s",
                                                strtotime($payment["paid_at"])
                                            ) ?>
                                        </td>

                                        <td>
                                            <a href="receipt.php?id=<?= (int) $payment["id_payment"] ?>"
                                                class="btn btn-primary btn-sm">
                                                Cetak Struk
                                            </a>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="11" class="text-center">
                                        Belum ada riwayat pembayaran.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <a href="index.php" class="btn btn-secondary w-100 mt-3">
                    Kembali ke Daftar Pembayaran
                </a>

                <a href="../dashboard.php" class="btn btn-dark w-100 mt-2">
                    Kembali ke Dashboard
                </a>

            </div>

        </div>

    </div>

</body>

</html>