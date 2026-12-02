
<?php

require_once "../app/helpers/auth.php";
requireRole("cashier");

require_once "../app/config/Database.php";

$database = new Database();
$conn = $database->connect();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$menus = $conn->query(
    "SELECT id_menu, menu_name, price, stock
     FROM menus
     WHERE stock > 0
     ORDER BY menu_name"
)->fetchAll(PDO::FETCH_ASSOC);

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $customer = trim($_POST["customer_name"] ?? "");
    $quantities = $_POST["quantity"] ?? [];

    if ($customer === "" || strlen($customer) > 100) {
        $error = "Nama pelanggan wajib diisi (maksimal 100 karakter).";
    } elseif (!is_array($quantities)) {
        $error = "Data pesanan tidak valid.";
    } else {

        $requested = [];

        foreach ($quantities as $id => $qty) {

            $id = filter_var($id, FILTER_VALIDATE_INT);
            $qty = filter_var($qty, FILTER_VALIDATE_INT);

            if ($id === false || $id === null ||
                $qty === false || $qty === null || $qty < 0) {
                $error = "Jumlah pesanan tidak valid.";
                break;
            }

            if ($qty > 0) {
                if ($qty > 1000) {
                    $error = "Jumlah pesanan terlalu besar.";
                    break;
                }

                $requested[$id] = $qty;
            }
        }

        if (!$error && empty($requested)) {
            $error = "Pilih minimal satu menu.";
        }

        if (!$error) {

            ksort($requested);

            try {

                $conn->beginTransaction();

                $items = [];
                $total = 0;

                // Periksa stok dan kunci data menu
                $findMenu = $conn->prepare(
                    "SELECT id_menu, menu_name, price, stock
                     FROM menus
                     WHERE id_menu = :id
                     FOR UPDATE"
                );

                foreach ($requested as $id => $qty) {

                    $findMenu->execute(["id" => $id]);
                    $menu = $findMenu->fetch(PDO::FETCH_ASSOC);

                    if (!$menu) {
                        throw new Exception("Menu tidak ditemukan.");
                    }

                    if ($qty > (int)$menu["stock"]) {
                        throw new Exception(
                            "Stok {$menu['menu_name']} tidak mencukupi."
                        );
                    }

                    $price = (float)$menu["price"];
                    $subtotal = round($price * $qty, 2);

                    $items[] = [
                        "id_menu" => $id,
                        "quantity" => $qty,
                        "price" => $price,
                        "subtotal" => $subtotal
                    ];

                    $total += $subtotal;
                }

                $total = round($total, 2);

                // Buat kode pesanan
                $orderCode = "ORD-" . date("YmdHis")
                    . "-" . strtoupper(bin2hex(random_bytes(3)));

                // Simpan pesanan utama
                $insertOrder = $conn->prepare(
                    "INSERT INTO orders
                     (id_user, order_code, customer_name, total_amount, status)
                     VALUES
                     (:user, :code, :customer, :total, 'pending')"
                );

                $insertOrder->execute([
                    "user" => $_SESSION["id_user"],
                    "code" => $orderCode,
                    "customer" => $customer,
                    "total" => $total
                ]);

                $orderId = $conn->lastInsertId();

                // Simpan rincian pesanan dan kurangi stok
                $insertDetail = $conn->prepare(
                    "INSERT INTO order_details
                     (id_order, id_menu, quantity, price, subtotal)
                     VALUES
                     (:order, :menu, :quantity, :price, :subtotal)"
                );

                $updateStock = $conn->prepare(
                    "UPDATE menus
                     SET stock = stock - :quantity
                     WHERE id_menu = :id"
                );

                foreach ($items as $item) {

                    $insertDetail->execute([
                        "order" => $orderId,
                        "menu" => $item["id_menu"],
                        "quantity" => $item["quantity"],
                        "price" => $item["price"],
                        "subtotal" => $item["subtotal"]
                    ]);

                    $updateStock->execute([
                        "quantity" => $item["quantity"],
                        "id" => $item["id_menu"]
                    ]);
                }

                // Simpan seluruh perubahan secara bersamaan
                $conn->commit();

                header("Location: index.php?success=1");
                exit;

            } catch (Throwable $ex) {

                if ($conn->inTransaction()) {
                    $conn->rollBack();
                }

                error_log($ex->getMessage());

                $error = $ex instanceof PDOException
                    ? "Terjadi kesalahan database. Silakan coba kembali."
                    : $ex->getMessage();
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">Buat Pesanan Restoran</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="orderForm">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <div class="mb-4">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text"
                       name="customer_name"
                       class="form-control"
                       maxlength="100"
                       value="<?= e($_POST["customer_name"] ?? "") ?>"
                       required>
            </div>

            <h5 class="mb-3">Pilih Menu</h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th width="150">Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($menus as $menu): ?>

                        <tr>
                            <td><?= e($menu["menu_name"]) ?></td>

                            <td>
                                Rp <?= number_format($menu["price"], 0, ",", ".") ?>
                            </td>

                            <td><?= (int)$menu["stock"] ?></td>

                            <td>
                                <input type="number"
                                       name="quantity[<?= (int)$menu["id_menu"] ?>]"
                                       class="form-control quantity"
                                       min="0"
                                       max="<?= (int)$menu["stock"] ?>"
                                       value="<?= e($_POST["quantity"][$menu["id_menu"]] ?? 0) ?>"
                                       data-price="<?= e($menu["price"]) ?>"
                                       data-stock="<?= (int)$menu["stock"] ?>">
                            </td>

                            <td class="subtotal">Rp 0</td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <?php if (empty($menus)): ?>
                <div class="alert alert-warning">
                    Tidak ada menu yang tersedia atau stok sedang habis.
                </div>
            <?php endif; ?>

            <div class="text-end mb-4">

                <h4>
                    Total:
                    <span id="total">Rp 0</span>
                </h4>

            </div>

            <button type="submit"
                    class="btn btn-primary"
                    <?= empty($menus) ? "disabled" : "" ?>>
                Simpan Pesanan
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

<script>
function formatRupiah(number) {
    return "Rp " + new Intl.NumberFormat("id-ID").format(number);
}

function calculateTotal() {

    let total = 0;

    document.querySelectorAll(".quantity").forEach(input => {

        let quantity = parseInt(input.value) || 0;
        const price = parseFloat(input.dataset.price);
        const stock = parseInt(input.dataset.stock);

        if (quantity < 0) quantity = 0;
        if (quantity > stock) quantity = stock;

        const subtotal = quantity * price;

        input.closest("tr").querySelector(".subtotal").textContent =
            formatRupiah(subtotal);

        total += subtotal;
    });

    document.getElementById("total").textContent =
        formatRupiah(total);
}

document.querySelectorAll(".quantity").forEach(input => {
    input.addEventListener("input", calculateTotal);
});

document.getElementById("orderForm").addEventListener("submit", function(event) {
    const inputs = document.querySelectorAll(".quantity");

    for (const input of inputs) {
        const qty = Number(input.value);

        if (!Number.isInteger(qty) || qty < 0 ||
            qty > Number(input.dataset.stock)) {
            event.preventDefault();
            alert("Jumlah pesanan tidak valid atau melebihi stok.");
            return;
        }
    }
});

calculateTotal();
</script>

</body>
</html>
