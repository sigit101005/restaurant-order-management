
<?php

abstract class User
{
    // Encapsulation: atribut dibuat private
    private $idUser;
    private $fullName;
    private $username;
    private $password;
    private $role;

    public function __construct(
        $idUser,
        $fullName,
        $username,
        $password,
        $role
    ) {
        $this->idUser = $idUser;
        $this->fullName = $fullName;
        $this->username = $username;
        $this->password = $password;
        $this->role = $role;
    }

    // Getter
    public function getIdUser()
    {
        return $this->idUser;
    }

    public function getFullName()
    {
        return $this->fullName;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getRole()
    {
        return $this->role;
    }

    // Memeriksa password
    public function verifyPassword($password)
    {
        return password_verify($password, $this->password);
    }

    // Method abstrak untuk polymorphism
    abstract public function getDashboardFeatures();
}
