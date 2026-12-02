
<?php

session_start();

require_once __DIR__ . "/../app/config/Database.php";

if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}

$database = new Database();
$conn = $database->connect();

$id_order = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id_order || $id_order <= 0) {
    die("ID pesanan tidak valid.");
}

// Mengambil data pesanan
$sql = "SELECT * FROM orders
        WHERE id_order = :id
        AND status = 'pending'";

$stmt = $conn->prepare($sql);
$stmt->execute(["id" => $id_order]);

$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Pesanan tidak ditemukan atau sudah dibayar.");
}

// Mengambil detail menu pesanan
$sqlDetail = "SELECT
                od.quantity,
                od.price,
                od.subtotal,
                m.menu_name
              FROM order_details od
              JOIN menus m ON od.id_menu = m.id_menu
              WHERE od.id_order = :id";

$stmtDetail = $conn->prepare($sqlDetail);
$stmtDetail->execute(["id" => $id_order]);

$details = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

if (!$details) {
    die("Detail pesanan tidak ditemukan.");
}

$total = (float) $order["total_amount"];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Proses Pembayaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body p-4">

            <h2 class="mb-4">Proses Pembayaran</h2>

            <h5>Informasi Pesanan</h5>

            <table class="table table-bordered">

                <tr>
                    <th width="30%">Kode Pesanan</th>
                    <td>
                        <?= htmlspecialchars($order["order_code"]) ?>
                    </td>
                </tr>

                <tr>
                    <th>Nama Pelanggan</th>
                    <td>
                        <?= htmlspecialchars($order["customer_name"]) ?>
                    </td>
                </tr>

                <tr>
                    <th>Total Tagihan</th>
                    <td class="fw-bold text-primary">
                        Rp <?= number_format($total, 0, ',', '.') ?>
                    </td>
                </tr>

            </table>

            <h5 class="mt-4">Detail Menu</h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php $no = 1; ?>

                    <?php foreach ($details as $detail): ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($detail["menu_name"]) ?>
                            </td>

                            <td>
                                Rp <?= number_format($detail["price"], 0, ',', '.') ?>
                            </td>

                            <td><?= $detail["quantity"] ?></td>

                            <td>
                                Rp <?= number_format($detail["subtotal"], 0, ',', '.') ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <hr>

            <h5 class="mb-3">Form Pembayaran</h5>

            <form action="store.php" method="POST">

                <input type="hidden"
                       name="id_order"
                       value="<?= $order["id_order"] ?>">

                <div class="mb-3">

                    <label class="form-label">
                        Metode Pembayaran
                    </label>

                    <select name="payment_method"
                            id="payment_method"
                            class="form-select"
                            required>

                        <option value="">-- Pilih Metode --</option>

                        <option value="cash">Cash</option>

                        <option value="transfer">Transfer</option>

                        <option value="qris">QRIS</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Jumlah Uang Dibayarkan
                    </label>

                    <input type="number"
                           name="amount_paid"
                           id="amount_paid"
                           class="form-control"
                           min="<?= $total ?>"
                           step="0.01"
                           placeholder="Masukkan jumlah pembayaran"
                           required>

                    <small class="text-muted">
                        Untuk Transfer dan QRIS, masukkan nominal sesuai tagihan.
                    </small>

                </div>

                <div class="alert alert-info">

                    Total Tagihan:

                    <strong>
                        Rp <?= number_format($total, 0, ',', '.') ?>
                    </strong>

                </div>

                <button type="submit"
                        class="btn btn-primary w-100">
                    Simpan Pembayaran
                </button>

            </form>

            <a href="index.php"
               class="btn btn-secondary w-100 mt-3">
                Kembali ke Daftar Pembayaran
            </a>

        </div>

    </div>

</div>

</body>
</html>
