
<?php

require_once __DIR__ . "/../config/Database.php";

class OrderService
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Mengambil daftar menu yang tersedia
    public function getAvailableMenus()
    {
        $sql = "SELECT id_menu, menu_name, price, stock
                FROM menus
                WHERE stock > 0
                ORDER BY menu_name ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
