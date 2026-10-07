<?php
class Koneksi
{
    protected $mysqli;

    public function __construct()
    {
        $this->mysqli = new mysqli("localhost", "root", "", "fullstack");
        if ($this->mysqli->connect_errno) {
            die("Koneksi gagal: " . $this->mysqli->connect_error);
        }
    }

    public function __destruct()
    {
        if ($this->mysqli) {
            $this->mysqli->close();
        }
    }
}
?>