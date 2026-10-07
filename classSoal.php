<?php
require_once "classKon.php";

class Soal extends Koneksi
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getQuestion($halaman_ke)
    {
        $sql = "SELECT * FROM soal WHERE halaman_ke = ? ORDER BY nomor ASC";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $halaman_ke);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getAllQuestion()
    {
        $sql = "SELECT * FROM soal ORDER BY nomor ASC";
        return $this->mysqli->query($sql);
    }
}
?>