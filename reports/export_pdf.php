
<?php

session_start();

require_once __DIR__ . "/../app/config/Database.php";
require_once __DIR__ . "/../vendor/autoload.php";

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION["role"] !== "admin") {
    die("Anda tidak memiliki akses.");
}

// Filter tanggal
$start_date = $_GET["start_date"] ?? date("Y-m-01");
$end_date = $_GET["end_date"] ?? date("Y-m-d");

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

$database = new Database();
$conn = $database->connect();

// Mengambil ringkasan
$sqlSummary = "SELECT
    COUNT(p.id_payment) AS total_transaksi,
    COALESCE(SUM(o.total_amount), 0) AS total_penjualan,
    COALESCE(SUM(p.amount_paid), 0) AS total_dibayar,
    COALESCE(SUM(p.change_amount), 0) AS total_kembalian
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

// Mengambil detail transaksi
$sql = "SELECT
    p.payment_method,
    p.paid_at,
    p.amount_paid,
    p.change_amount,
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

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Membuat HTML PDF
$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 10px;
        color: #222;
    }

    h2 {
        text-align: center;
        margin-bottom: 5px;
    }

    .subtitle {
        text-align: center;
        margin-bottom: 20px;
    }

    .summary {
        width: 100%;
        margin-bottom: 20px;
        border-collapse: collapse;
    }

    .summary td {
        padding: 8px;
        border: 1px solid #ccc;
    }

    table.report {
        width: 100%;
        border-collapse: collapse;
    }

    table.report th,
    table.report td {
        border: 1px solid #999;
        padding: 6px;
        text-align: left;
    }

    table.report th {
        background-color: #222;
        color: white;
    }

    .total {
        margin-top: 20px;
        text-align: right;
    }

    .footer {
        margin-top: 30px;
        text-align: center;
        font-size: 9px;
    }
</style>
</head>

<body>

<h2>LAPORAN PENJUALAN RESTORAN</h2>

<div class="subtitle">
    Periode: ' . date("d-m-Y", strtotime($start_date)) .
    ' sampai ' . date("d-m-Y", strtotime($end_date)) . '
</div>

<table class="summary">
    <tr>
        <td><strong>Total Transaksi</strong></td>
        <td>' . $summary["total_transaksi"] . '</td>
    </tr>

    <tr>
        <td><strong>Total Penjualan</strong></td>
        <td>' . rupiah($summary["total_penjualan"]) . '</td>
    </tr>

    <tr>
        <td><strong>Total Uang Dibayarkan</strong></td>
        <td>' . rupiah($summary["total_dibayar"]) . '</td>
    </tr>

    <tr>
        <td><strong>Total Uang Kembalian</strong></td>
        <td>' . rupiah($summary["total_kembalian"]) . '</td>
    </tr>
</table>

<h3>Detail Transaksi Penjualan</h3>

<table class="report">
<thead>
<tr>
    <th>No</th>
    <th>Kode Pesanan</th>
    <th>Pelanggan</th>
    <th>Kasir</th>
    <th>Metode</th>
    <th>Total</th>
    <th>Dibayar</th>
    <th>Kembalian</th>
    <th>Tanggal</th>
</tr>
</thead>
<tbody>';

if (count($reports) > 0) {

    $no = 1;

    foreach ($reports as $report) {

        $html .= '
        <tr>
            <td>' . $no++ . '</td>
            <td>' . e($report["order_code"]) . '</td>
            <td>' . e($report["customer_name"]) . '</td>
            <td>' . e($report["full_name"]) . '</td>
            <td>' . strtoupper(e($report["payment_method"])) . '</td>
            <td>' . rupiah($report["total_amount"]) . '</td>
            <td>' . rupiah($report["amount_paid"]) . '</td>
            <td>' . rupiah($report["change_amount"]) . '</td>
            <td>' . date(
                "d-m-Y H:i:s",
                strtotime($report["paid_at"])
            ) . '</td>
        </tr>';
    }

} else {

    $html .= '
    <tr>
        <td colspan="9" style="text-align:center;">
            Tidak ada transaksi pada periode ini.
        </td>
    </tr>';
}

$html .= '
</tbody>
</table>

<div class="total">
    <strong>Total Penjualan: ' .
    rupiah($summary["total_penjualan"]) .
    '</strong>
</div>

<div class="footer">
    Laporan dibuat pada ' . date("d-m-Y H:i:s") . '
    <br>
    Restaurant Order Management System
</div>

</body>
</html>';

// Konfigurasi Dompdf
$options = new Options();
$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);

$dompdf->loadHtml($html, 'UTF-8');

$dompdf->setPaper('A4', 'landscape');

$dompdf->render();

// Download PDF
$filename = "Laporan_Penjualan_" .
    $start_date . "_sampai_" . $end_date . ".pdf";

$dompdf->stream($filename, [
    "Attachment" => true
]);

exit;
