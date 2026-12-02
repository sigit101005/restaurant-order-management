
<?php

require_once "User.php";

class Admin extends User
{
    public function __construct($idUser, $fullName, $username, $password)
    {
        parent::__construct(
            $idUser,
            $fullName,
            $username,
            $password,
            "admin"
        );
    }

    public function getDashboardFeatures()
    {
        return [
            "Mengelola menu",
            "Mengelola kategori",
            "Mengelola pengguna",
            "Melihat seluruh pesanan",
            "Melihat laporan transaksi"
        ];
    }
}
