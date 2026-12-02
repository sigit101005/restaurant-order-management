<?php

session_start();

require_once __DIR__ . "/../app/config/Database.php";

if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION["role"] !== "admin") {
    die("Anda tidak memiliki akses ke halaman laporan.");
}

$database = new Database();
$conn = $database->connect();

// Filter tanggal
$start_date = $_GET["start_date"] ?? date("Y-m-01");
$end_date = $_GET["end_date"] ?? date("Y-m-d");

// Validasi tanggal
function validDate($date)
{
    $d = DateTime::createFromFormat("!Y-m-d", $date);

    return $d && $d->format("Y-m-d") === $date;
}

if (
    !validDate($start_date) ||
    !validDate($end_date) ||
    $start_date > $end_date
) {
    die("Rentang tanggal tidak valid.");
}

// Mengambil ringkasan penjualan
$sqlSummary = "SELECT
                    COUNT(p.id_payment) AS total_transaksi,
                    COALESCE(SUM(o.total_amount), 0) AS total_penjualan,
                    COALESCE(SUM(p.amount_paid), 0) AS total_dibayar
               FROM payments p
               JOIN orders o ON p.id_order = o.id_order
               WHERE p.payment_status = 'paid'
               AND p.paid_at >= :start_date
               AND p.paid_at < DATE_ADD(:end_date, INTERVAL 1 DAY)";

$stmt = $conn->prepare($sqlSummary);

$stmt->execute([
    "start_date" => $start_date . " 00:00:00",
    "end_date" => $end_date . " 00:00:00"
]);

$summary = $stmt->fetch(PDO::FETCH_ASSOC);

// Mengambil daftar transaksi
$sql = "SELECT
            p.id_payment,
            p.payment_method,
            p.paid_at,
            p.amount_paid,
            o.order_code,
            o.customer_name,
            o.total_amount,
            u.full_name
        FROM payments p
        JOIN orders o ON p.id_order = o.id_order
        JOIN users u ON o.id_user = u.id_user
        WHERE p.payment_status = 'paid'
        AND p.paid_at >= :start_date
        AND p.paid_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
        ORDER BY p.paid_at DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    "start_date" => $start_date . " 00:00:00",
    "end_date" => $end_date . " 00:00:00"
]);

$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

function rupiah($amount)
{
    return "Rp " . number_format((float)$amount, 0, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Penjualan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-body p-4">

                <h2 class="mb-4">Laporan Penjualan</h2>

                <p>
                    Login sebagai:
                    <strong>
                        <?= htmlspecialchars($_SESSION["full_name"]) ?>
                    </strong>
                </p>

                <!-- Filter Tanggal -->
                <form method="GET" class="row g-3 mb-4">

                    <div class="col-md-5">

                        <label class="form-label">
                            Dari Tanggal
                        </label>

                        <input type="date"
                            name="start_date"
                            class="form-control"
                            value="<?= htmlspecialchars($start_date) ?>"
                            required>

                    </div>

                    <div class="col-md-5">

                        <label class="form-label">
                            Sampai Tanggal
                        </label>

                        <input type="date"
                            name="end_date"
                            class="form-control"
                            value="<?= htmlspecialchars($end_date) ?>"
                            required>

                    </div>

                    <div class="col-md-2 d-flex align-items-end">

                        <button type="submit"
                            class="btn btn-primary w-100">
                            Tampilkan
                        </button>

                    </div>

                    <div class="mb-4">
                        <a href="export_excel.php?start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>"
                            class="btn btn-success">
                            Download Excel
                        </a>

                        <a href="export_pdf.php?start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>"
                            class="btn btn-danger">
                            Download PDF
                        </a>
                        
                    </div>

                </form>

                <!-- Ringkasan -->
                <div class="row g-3 mb-4">

                    <div class="col-md-4">

                        <div class="card bg-primary text-white">

                            <div class="card-body">

                                <h6>Total Transaksi</h6>

                                <h3>
                                    <?= $summary["total_transaksi"] ?>
                                </h3>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card bg-success text-white">

                            <div class="card-body">

                                <h6>Total Penjualan</h6>

                                <h3>
                                    <?= rupiah($summary["total_penjualan"]) ?>
                                </h3>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card bg-info text-dark">

                            <div class="card-body">

                                <h6>Total Uang Dibayarkan</h6>

                                <h3>
                                    <?= rupiah($summary["total_dibayar"]) ?>
                                </h3>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Tabel Laporan -->
                <h5 class="mb-3">Detail Transaksi Penjualan</h5>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead class="table-dark">

                            <tr>
                                <th>No</th>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Metode</th>
                                <th>Total</th>
                                <th>Tanggal</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (count($reports) > 0): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($reports as $report): ?>

                                    <tr>

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= htmlspecialchars($report["order_code"]) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($report["customer_name"]) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($report["full_name"]) ?>
                                        </td>

                                        <td>
                                            <?= strtoupper(htmlspecialchars($report["payment_method"])) ?>
                                        </td>

                                        <td>
                                            <?= rupiah($report["total_amount"]) ?>
                                        </td>

                                        <td>
                                            <?= date(
                                                "d-m-Y H:i:s",
                                                strtotime($report["paid_at"])
                                            ) ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center">
                                        Tidak ada transaksi pada periode ini.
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