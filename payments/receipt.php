
<?php

session_start();

require_once __DIR__ . "/../app/config/Database.php";

if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}

$database = new Database();
$conn = $database->connect();

$id_payment = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id_payment || $id_payment <= 0) {
    die("ID pembayaran tidak valid.");
}

// Mengambil data pembayaran dan pesanan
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
        WHERE p.id_payment = :id
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->execute(["id" => $id_payment]);

$payment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$payment) {
    die("Data pembayaran tidak ditemukan.");
}

// Mengambil detail menu pesanan
$sqlDetail = "SELECT
                od.quantity,
                od.price,
                od.subtotal,
                m.menu_name
              FROM order_details od
              JOIN menus m ON od.id_menu = m.id_menu
              JOIN orders o ON od.id_order = o.id_order
              WHERE o.id_order = (
                  SELECT id_order
                  FROM payments
                  WHERE id_payment = :id
              )";

$stmtDetail = $conn->prepare($sqlDetail);
$stmtDetail->execute(["id" => $id_payment]);

$details = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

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

    <title>Struk Pembayaran</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #eee;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .receipt {
            width: 80mm;
            background: white;
            margin: auto;
            padding: 8mm 5mm;
            color: #000;
            font-size: 12px;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .info {
            margin: 5px 0;
            overflow-wrap: anywhere;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        td {
            padding: 4px 0;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .total {
            font-size: 14px;
            font-weight: bold;
        }

        .actions {
            width: 80mm;
            margin: 15px auto;
            display: flex;
            gap: 8px;
        }

        .actions button,
        .actions a {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            color: white;
            cursor: pointer;
            font-size: 12px;
        }

        .print {
            background: #0d6efd;
        }

        .back {
            background: #6c757d;
        }

        @media print {

            @page {
                size: 80mm auto;
                margin: 0;
            }

            body {
                background: white;
                padding: 0;
                margin: 0;
            }

            .receipt {
                width: 80mm;
                margin: 0;
                padding: 5mm;
            }

            .actions {
                display: none;
            }
        }
    </style>

</head>

<body>

<div class="receipt">

    <div class="center">

        <h2 style="margin: 0 0 5px;">
            RESTORAN
        </h2>

        <p style="margin: 0;">
            Bukti Pembayaran
        </p>

    </div>

    <div class="divider"></div>

    <div class="info">
        Kode: <?= htmlspecialchars($payment["order_code"]) ?>
    </div>

    <div class="info">
        Pelanggan:
        <?= htmlspecialchars($payment["customer_name"]) ?>
    </div>

    <div class="info">
        Kasir:
        <?= htmlspecialchars($payment["full_name"]) ?>
    </div>

    <div class="info">
        Tanggal:
        <?= date("d-m-Y H:i:s", strtotime($payment["paid_at"])) ?>
    </div>

    <div class="divider"></div>

    <table>

        <tbody>

        <?php foreach ($details as $detail): ?>

            <tr>
                <td colspan="2" class="bold">
                    <?= htmlspecialchars($detail["menu_name"]) ?>
                </td>
            </tr>

            <tr>
                <td>
                    <?= (int) $detail["quantity"] ?> x
                    <?= rupiah($detail["price"]) ?>
                </td>

                <td class="right">
                    <?= rupiah($detail["subtotal"]) ?>
                </td>
            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

    <div class="divider"></div>

    <table>

        <tr>
            <td>Total Tagihan</td>
            <td class="right bold">
                <?= rupiah($payment["total_amount"]) ?>
            </td>
        </tr>

        <tr>
            <td>Metode Pembayaran</td>
            <td class="right bold">
                <?= strtoupper(htmlspecialchars($payment["payment_method"])) ?>
            </td>
        </tr>

        <tr>
            <td>Uang Dibayarkan</td>
            <td class="right">
                <?= rupiah($payment["amount_paid"]) ?>
            </td>
        </tr>

        <tr>
            <td>Uang Kembalian</td>
            <td class="right">
                <?= rupiah($payment["change_amount"]) ?>
            </td>
        </tr>

    </table>

    <div class="divider"></div>

    <div class="center">

        <p class="bold">
            STATUS: <?= strtoupper(htmlspecialchars($payment["payment_status"])) ?>
        </p>

        <p>
            Terima kasih atas kunjungan Anda.
        </p>

        <p>
            Selamat menikmati hidangan!
        </p>

        <p style="font-size: 10px;">
            Simpan struk ini sebagai bukti pembayaran.
        </p>

    </div>

</div>

<div class="actions">

    <button class="print" onclick="window.print()">
        Cetak Struk
    </button>

    <a href="history.php" class="back">
        Kembali
    </a>

</div>

</body>
</html>
