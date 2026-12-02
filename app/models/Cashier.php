
<?php

require_once "User.php";

class Cashier extends User
{
    public function __construct($idUser, $fullName, $username, $password)
    {
        parent::__construct(
            $idUser,
            $fullName,
            $username,
            $password,
            "cashier"
        );
    }

    public function getDashboardFeatures()
    {
        return [
            "Melihat daftar menu",
            "Membuat pesanan",
            "Memproses pembayaran",
            "Melihat riwayat transaksi"
        ];
    }
}
