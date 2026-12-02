<?php

require_once "app/helpers/auth.php";
requireLogin();

require_once "app/config/Database.php";

$role = $_SESSION["role"];
$full_name = $_SESSION["full_name"];
$id_user = $_SESSION["id_user"];

$database = new Database();
$conn = $database->connect();

// Statistik transaksi dan pendapatan
$sql = "
    SELECT
        COUNT(CASE
            WHEN DATE(p.paid_at) = CURDATE() THEN 1
        END) AS today_transactions,

        COALESCE(SUM(CASE
            WHEN DATE(p.paid_at) = CURDATE()
            THEN (p.amount_paid - p.change_amount)
            ELSE 0
        END), 0) AS today_revenue,

        COUNT(CASE
            WHEN MONTH(p.paid_at) = MONTH(CURDATE())
            AND YEAR(p.paid_at) = YEAR(CURDATE())
            THEN 1
        END) AS month_transactions,

        COALESCE(SUM(CASE
            WHEN MONTH(p.paid_at) = MONTH(CURDATE())
            AND YEAR(p.paid_at) = YEAR(CURDATE())
            THEN (p.amount_paid - p.change_amount)
            ELSE 0
        END), 0) AS month_revenue

    FROM payments p
    INNER JOIN orders o ON p.id_order = o.id_order
    WHERE p.payment_status = 'paid'
";

$params = [];

if ($role === "cashier") {
    $sql .= " AND o.id_user = :id_user";
    $params["id_user"] = $id_user;
}

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Grafik penjualan 7 hari terakhir
$sqlChart = "
    SELECT
        DATE(p.paid_at) AS tanggal,
        SUM(p.amount_paid - p.change_amount) AS pendapatan
    FROM payments p
    INNER JOIN orders o ON p.id_order = o.id_order
    WHERE p.payment_status = 'paid'
      AND p.paid_at >= CURDATE() - INTERVAL 6 DAY
      AND p.paid_at < CURDATE() + INTERVAL 1 DAY
";

if ($role === "cashier") {
    $sqlChart .= " AND o.id_user = :id_user";
}

$sqlChart .= " GROUP BY DATE(p.paid_at) ORDER BY tanggal ASC";

$stmtChart = $conn->prepare($sqlChart);

if ($role === "cashier") {
    $stmtChart->execute(["id_user" => $id_user]);
} else {
    $stmtChart->execute();
}

$chartResults = $stmtChart->fetchAll(PDO::FETCH_ASSOC);

// Siapkan 7 tanggal, termasuk tanggal tanpa transaksi
$labels = [];
$revenues = [];
$revenueByDate = [];

foreach ($chartResults as $row) {
    $revenueByDate[$row["tanggal"]] = (float)$row["pendapatan"];
}

for ($i = 6; $i >= 0; $i--) {
    $date = date("Y-m-d", strtotime("-$i days"));

    $labels[] = date("d/m", strtotime($date));
    $revenues[] = $revenueByDate[$date] ?? 0;
}

function rupiah($value)
{
    return "Rp " . number_format((float)$value, 0, ",", ".");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Restaurant Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-light">

    <div class="container mt-5 mb-5">

        <div class="card shadow p-4">

            <h2>Restaurant Dashboard</h2>

            <p>
                Selamat datang,
                <strong><?= htmlspecialchars($full_name, ENT_QUOTES, "UTF-8") ?></strong>
            </p>

            <p>
                Role:
                <span class="badge bg-primary">
                    <?= htmlspecialchars($role, ENT_QUOTES, "UTF-8") ?>
                </span>
            </p>

            <hr>

            <h4 class="mb-3">Statistik Penjualan</h4>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <div class="card bg-primary text-white h-100">
                        <div class="card-body">
                            <h6>Transaksi Hari Ini</h6>
                            <h3><?= (int)$stats["today_transactions"] ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <h6>Pendapatan Hari Ini</h6>
                            <h3><?= rupiah($stats["today_revenue"]) ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card bg-info text-white h-100">
                        <div class="card-body">
                            <h6>Transaksi Bulan Ini</h6>
                            <h3><?= (int)$stats["month_transactions"] ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card bg-dark text-white h-100">
                        <div class="card-body">
                            <h6>Pendapatan Bulan Ini</h6>
                            <h3><?= rupiah($stats["month_revenue"]) ?></h3>
                        </div>
                    </div>
                </div>
                <div class="row g-3 mb-4"></div>
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            Grafik Pendapatan 7 Hari Terakhir
                        </h5>

                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>

            <?php if ($role === "admin"): ?>

                <h4>Menu Administrator</h4>

                <div class="list-group mb-4">

                    <a href="menus/index.php" class="list-group-item list-group-item-action">
                        Kelola Menu
                    </a>

                    <a href="categories/index.php" class="list-group-item list-group-item-action">
                        Kelola Kategori
                    </a>

                    <a href="users/index.php" class="list-group-item list-group-item-action">
                        Kelola Pengguna
                    </a>

                    <a href="orders/index.php" class="list-group-item list-group-item-action">
                        Lihat Seluruh Pesanan
                    </a>

                    <a href="payments/index.php" class="list-group-item list-group-item-action">
                        Daftar Pembayaran
                    </a>

                    <a href="payments/history.php" class="list-group-item list-group-item-action">
                        Riwayat Pembayaran
                    </a>

                    <a href="reports/index.php" class="list-group-item list-group-item-action">
                        Laporan Penjualan
                    </a>

                </div>

            <?php elseif ($role === "cashier"): ?>

                <h4>Menu Kasir</h4>

                <div class="list-group mb-4">

                    <a href="menus/index.php" class="list-group-item list-group-item-action">
                        Lihat Menu
                    </a>

                    <a href="orders/index.php" class="list-group-item list-group-item-action">
                        Lihat Pesanan
                    </a>

                    <a href="payments/index.php" class="list-group-item list-group-item-action">
                        Proses Pembayaran
                    </a>

                    <a href="payments/history.php" class="list-group-item list-group-item-action">
                        Riwayat Pembayaran
                    </a>

                </div>

            <?php endif; ?>

            <a href="logout.php" class="btn btn-danger w-100">
                Logout
            </a>

        </div>

    </div>

    <script>
        const labels = <?= json_encode($labels) ?>;
        const revenues = <?= json_encode($revenues) ?>;

        const ctx = document.getElementById("salesChart");

        new Chart(ctx, {
            type: "bar",

            data: {
                labels: labels,
                datasets: [{
                    label: "Pendapatan (Rupiah)",
                    data: revenues,
                    backgroundColor: "rgba(13, 110, 253, 0.7)",
                    borderColor: "rgba(13, 110, 253, 1)",
                    borderWidth: 1
                }]
            },

            options: {
                responsive: true,

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return "Rp " + value.toLocaleString("id-ID");
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>

</html>