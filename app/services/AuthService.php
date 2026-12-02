
<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Admin.php";
require_once __DIR__ . "/../models/Cashier.php";

class AuthService
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function login($username, $password)
    {
        try {

            if (empty($username) || empty($password)) {
                throw new InvalidArgumentException(
                    "Username dan password wajib diisi."
                );
            }

            $sql = "SELECT * FROM users
                    WHERE username = :username
                    LIMIT 1";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                "username" => $username
            ]);

            $data = $stmt->fetch();

            if (!$data) {
                return false;
            }

            if (!password_verify(
                $password,
                $data["password"]
            )) {
                return false;
            }

            if ($data["role"] === "admin") {

                return new Admin(
                    $data["id_user"],
                    $data["full_name"],
                    $data["username"],
                    $data["password"]
                );
            } elseif ($data["role"] === "cashier") {

                return new Cashier(
                    $data["id_user"],
                    $data["full_name"],
                    $data["username"],
                    $data["password"]
                );
            }

            return false;
        } catch (PDOException $e) {

            error_log($e->getMessage());

            throw new RuntimeException(
                "Terjadi kesalahan pada database."
            );
        }
    }
}
