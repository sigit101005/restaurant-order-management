<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "../app/config/Database.php";

function response($statusCode, $data)
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

try {
    // API ini hanya menerima metode GET
    // API menerima GET dan POST
    $method = $_SERVER["REQUEST_METHOD"];

    if (!in_array($method, ["GET", "POST", "PUT", "DELETE"])) {
        header("Allow: GET, POST, PUT, DELETE");

        response(405, [
            "success" => false,
            "message" => "Metode HTTP tidak diizinkan."
        ]);
    }

    $database = new Database();
    $conn = $database->connect();

    // Proses POST untuk menambahkan menu
    if ($method === "POST") {

        $contentType = $_SERVER["CONTENT_TYPE"] ?? "";

        if (stripos($contentType, "application/json") === false) {
            response(415, [
                "success" => false,
                "message" => "Content-Type harus application/json."
            ]);
        }

        $input = json_decode(file_get_contents("php://input"), true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($input)) {
            response(400, [
                "success" => false,
                "message" => "Format JSON tidak valid."
            ]);
        }

        $menuName = trim($input["menu_name"] ?? "");
        $description = trim($input["description"] ?? "");
        $price = $input["price"] ?? null;
        $stock = $input["stock"] ?? null;
        $idCategory = $input["id_category"] ?? null;

        // Validasi nama menu
        if ($menuName === "" || strlen($menuName) > 100) {
            response(400, [
                "success" => false,
                "message" => "Nama menu wajib diisi dan maksimal 100 karakter."
            ]);
        }

        // Validasi deskripsi
        if (strlen($description) > 255) {
            response(400, [
                "success" => false,
                "message" => "Deskripsi maksimal 255 karakter."
            ]);
        }

        // Validasi harga
        if (!is_numeric($price) || $price < 0) {
            response(400, [
                "success" => false,
                "message" => "Harga harus berupa angka dan tidak boleh negatif."
            ]);
        }

        // Validasi stok dan kategori
        if (
            filter_var($stock, FILTER_VALIDATE_INT) === false ||
            $stock < 0 ||
            filter_var($idCategory, FILTER_VALIDATE_INT) === false ||
            $idCategory < 1
        ) {
            response(400, [
                "success" => false,
                "message" => "Stok atau ID kategori tidak valid."
            ]);
        }

        // Periksa kategori
        $checkCategory = $conn->prepare(
            "SELECT id_category FROM categories WHERE id_category = :id"
        );

        $checkCategory->execute(["id" => $idCategory]);

        if (!$checkCategory->fetch()) {
            response(400, [
                "success" => false,
                "message" => "Kategori tidak ditemukan."
            ]);
        }

        // Simpan menu
        $sql = "
        INSERT INTO menus
        (menu_name, description, price, stock, id_category)
        VALUES
        (:name, :description, :price, :stock, :category)
    ";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            "name" => $menuName,
            "description" => $description,
            "price" => $price,
            "stock" => $stock,
            "category" => $idCategory
        ]);

        response(201, [
            "success" => true,
            "message" => "Menu berhasil ditambahkan.",
            "data" => [
                "id_menu" => (int)$conn->lastInsertId(),
                "menu_name" => $menuName,
                "description" => $description,
                "price" => $price,
                "stock" => (int)$stock,
                "id_category" => (int)$idCategory
            ]
        ]);
    }


    // Proses PUT untuk memperbarui menu
    if ($method === "PUT") {

        $contentType = $_SERVER["CONTENT_TYPE"] ?? "";

        if (stripos($contentType, "application/json") === false) {
            response(415, [
                "success" => false,
                "message" => "Content-Type harus application/json."
            ]);
        }

        $input = json_decode(file_get_contents("php://input"), true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($input)) {
            response(400, [
                "success" => false,
                "message" => "Format JSON tidak valid."
            ]);
        }

        $id = filter_var($input["id_menu"] ?? null, FILTER_VALIDATE_INT);
        $menuName = trim($input["menu_name"] ?? "");
        $description = trim($input["description"] ?? "");
        $price = $input["price"] ?? null;
        $stock = $input["stock"] ?? null;
        $idCategory = $input["id_category"] ?? null;

        // Validasi ID
        if ($id === false || $id === null || $id < 1) {
            response(400, [
                "success" => false,
                "message" => "ID menu tidak valid."
            ]);
        }

        // Periksa apakah menu tersedia
        $checkMenu = $conn->prepare(
            "SELECT id_menu FROM menus WHERE id_menu = :id"
        );
        $checkMenu->execute(["id" => $id]);

        if (!$checkMenu->fetch()) {
            response(404, [
                "success" => false,
                "message" => "Menu tidak ditemukan."
            ]);
        }

        // Validasi nama
        if ($menuName === "" || strlen($menuName) > 100) {
            response(400, [
                "success" => false,
                "message" => "Nama menu wajib diisi dan maksimal 100 karakter."
            ]);
        }

        if (strlen($description) > 255) {
            response(400, [
                "success" => false,
                "message" => "Deskripsi maksimal 255 karakter."
            ]);
        }

        // Validasi harga
        if (!is_numeric($price) || !is_finite((float)$price) || $price < 0) {
            response(400, [
                "success" => false,
                "message" => "Harga tidak valid."
            ]);
        }

        // Validasi stok dan kategori
        if (
            filter_var($stock, FILTER_VALIDATE_INT) === false ||
            $stock < 0 ||
            filter_var($idCategory, FILTER_VALIDATE_INT) === false ||
            $idCategory < 1
        ) {
            response(400, [
                "success" => false,
                "message" => "Stok atau ID kategori tidak valid."
            ]);
        }

        // Periksa kategori
        $checkCategory = $conn->prepare(
            "SELECT id_category FROM categories WHERE id_category = :id"
        );
        $checkCategory->execute(["id" => $idCategory]);

        if (!$checkCategory->fetch()) {
            response(400, [
                "success" => false,
                "message" => "Kategori tidak ditemukan."
            ]);
        }

        // Perbarui data menu
        $sql = "
        UPDATE menus
        SET menu_name = :name,
            description = :description,
            price = :price,
            stock = :stock,
            id_category = :category
        WHERE id_menu = :id
    ";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            "name" => $menuName,
            "description" => $description,
            "price" => $price,
            "stock" => $stock,
            "category" => $idCategory,
            "id" => $id
        ]);

        response(200, [
            "success" => true,
            "message" => "Menu berhasil diperbarui.",
            "data" => [
                "id_menu" => (int)$id,
                "menu_name" => $menuName,
                "description" => $description,
                "price" => $price,
                "stock" => (int)$stock,
                "id_category" => (int)$idCategory
            ]
        ]);
    }


    // Proses DELETE untuk menghapus menu
    if ($method === "DELETE") {

        $contentType = $_SERVER["CONTENT_TYPE"] ?? "";

        if (stripos($contentType, "application/json") === false) {
            response(415, [
                "success" => false,
                "message" => "Content-Type harus application/json."
            ]);
        }

        $input = json_decode(file_get_contents("php://input"), true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($input)) {
            response(400, [
                "success" => false,
                "message" => "Format JSON tidak valid."
            ]);
        }

        $id = filter_var($input["id_menu"] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id < 1) {
            response(400, [
                "success" => false,
                "message" => "ID menu tidak valid."
            ]);
        }

        // Periksa keberadaan menu
        $check = $conn->prepare(
            "SELECT id_menu FROM menus WHERE id_menu = :id"
        );

        $check->execute(["id" => $id]);

        if (!$check->fetch()) {
            response(404, [
                "success" => false,
                "message" => "Menu tidak ditemukan."
            ]);
        }

        // Hapus menu
        try {
            $stmt = $conn->prepare(
                "DELETE FROM menus WHERE id_menu = :id"
            );

            $stmt->execute(["id" => $id]);
        } catch (PDOException $e) {
            if (
                $e->getCode() === "23000" ||
                (int)($e->errorInfo[1] ?? 0) === 1451
            ) {
                response(409, [
                    "success" => false,
                    "message" => "Menu tidak dapat dihapus karena memiliki riwayat transaksi."
                ]);
            }

            throw $e;
        }

        response(200, [
            "success" => true,
            "message" => "Menu berhasil dihapus."
        ]);
    }


    // Jika ID menu dikirim, tampilkan satu menu
    if (isset($_GET["id"])) {

        $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);

        if ($id === false || $id < 1) {
            response(400, [
                "success" => false,
                "message" => "ID menu tidak valid."
            ]);
        }

        $sql = "
            SELECT
                m.id_menu,
                m.menu_name,
                m.description,
                m.price,
                m.stock,
                m.id_category,
                c.category_name
            FROM menus m
            INNER JOIN categories c
                ON m.id_category = c.id_category
            WHERE m.id_menu = :id
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute(["id" => $id]);

        $menu = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$menu) {
            response(404, [
                "success" => false,
                "message" => "Menu tidak ditemukan."
            ]);
        }

        response(200, [
            "success" => true,
            "message" => "Data menu berhasil ditemukan.",
            "data" => $menu
        ]);
    }

    // Jika tidak ada ID, tampilkan semua menu
    $sql = "
        SELECT
            m.id_menu,
            m.menu_name,
            m.description,
            m.price,
            m.stock,
            m.id_category,
            c.category_name
        FROM menus m
        INNER JOIN categories c
            ON m.id_category = c.id_category
        ORDER BY m.id_menu DESC
    ";

    $stmt = $conn->query($sql);
    $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);

    response(200, [
        "success" => true,
        "message" => "Data menu berhasil diambil.",
        "total_data" => count($menus),
        "data" => $menus
    ]);
} catch (PDOException $e) {

    error_log($e->getMessage());

    response(500, [
        "success" => false,
        "message" => "Terjadi kesalahan pada database."
    ]);
} catch (Throwable $e) {

    error_log($e->getMessage());

    response(500, [
        "success" => false,
        "message" => "Terjadi kesalahan pada server."
    ]);
}
