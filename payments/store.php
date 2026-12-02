
<?php

session_start();

require_once __DIR__ . "/../app/config/Database.php";

if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id_order = filter_input(INPUT_POST, "id_order", FILTER_VALIDATE_INT);
$payment_method = $_POST["payment_method"] ?? "";
$amount_input = $_POST["amount_paid"] ?? "";

$allowed_methods = ["cash", "transfer", "qris"];

if (
    !$id_order ||
    !in_array($payment_method, $allowed_methods, true) ||
    !is_numeric($amount_input) ||
    !is_finite((float) $amount_input) ||
    (float) $amount_input < 0
) {
    die("Data pembayaran tidak valid.");
}

$amount_paid = round((float) $amount_input, 2);

$database = new Database();
$conn = $database->connect();

try {

    $conn->beginTransaction();

    // Mengunci data pesanan
    $sql = "SELECT *
            FROM orders
            WHERE id_order = :id
            FOR UPDATE";

    $stmt = $conn->prepare($sql);
    $stmt->execute(["id" => $id_order]);

    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        throw new Exception("Pesanan tidak ditemukan.");
    }

    if ($order["status"] !== "pending") {
        throw new Exception("Pesanan sudah diproses atau dibayar.");
    }

    $total = round((float) $order["total_amount"], 2);

    if ($total <= 0) {
        throw new Exception("Total pesanan tidak valid.");
    }

    // Memastikan belum ada pembayaran
    $sqlCheck = "SELECT id_payment
                 FROM payments
                 WHERE id_order = :id";

    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->execute(["id" => $id_order]);

    if ($stmtCheck->fetch()) {
        throw new Exception("Pesanan sudah memiliki data pembayaran.");
    }

    // Menghitung uang kembalian
    if ($payment_method === "cash") {

        if ($amount_paid < $total) {
            throw new Exception("Uang tunai kurang dari total tagihan.");
        }

        $change_amount = round($amount_paid - $total, 2);

    } else {

        if ($amount_paid != $total) {
            throw new Exception(
                "Pembayaran transfer dan QRIS harus sesuai total tagihan."
            );
        }

        $change_amount = 0;
    }

    // Menyimpan pembayaran
    $sqlPayment = "INSERT INTO payments
                   (
                       id_order,
                       payment_method,
                       amount_paid,
                       change_amount,
                       payment_status
                   )
                   VALUES
                   (
                       :id_order,
                       :method,
                       :amount,
                       :change_amount,
                       'paid'
                   )";

    $stmtPayment = $conn->prepare($sqlPayment);

    $stmtPayment->execute([
        "id_order" => $id_order,
        "method" => $payment_method,
        "amount" => $amount_paid,
        "change_amount" => $change_amount
    ]);

    // Memperbarui status pesanan
    $sqlUpdate = "UPDATE orders
                  SET status = 'completed'
                  WHERE id_order = :id";

    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->execute(["id" => $id_order]);

    // Menyelesaikan transaksi database
    $conn->commit();

    // Menyimpan informasi pembayaran untuk ditampilkan
    $_SESSION["payment_result"] = [
        "order_code" => $order["order_code"],
        "payment_method" => $payment_method,
        "total" => $total,
        "amount_paid" => $amount_paid,
        "change_amount" => $change_amount
    ];

    header("Location: index.php?success=1");
    exit;

} catch (Throwable $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(400);

    echo "<h3>Pembayaran gagal</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo '<a href="create.php?id=' . (int) $id_order . '">Kembali</a>';

    exit;
}
