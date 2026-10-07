<?php
require_once "classKon.php";

class Soal extends Koneksi
{
    public function __construct()
    {
        parent::__construct();
    }

    //ngambil soal/halaman
    public function getQuestion($halaman_ke)
    {
        $sql = "SELECT * FROM soal WHERE halaman_ke = ? ORDER BY nomor ASC";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $halaman_ke);
        $stmt->execute();
        $res = $stmt->get_result();

        $data = array();
        while ($row = $res->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }

    //nagambil soal
    public function getAllQuestion()
    {
        $sql = "SELECT * FROM soal ORDER BY nomor ASC";
        $res = $this->mysqli->query($sql);

        $data = array();
        while ($row = $res->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    //buat ambil no hal terakhir
    public function getHalamanTerakhir()
    {
        $sql = "SELECT MAX(halaman_ke) AS max_hal FROM soal";
        $res = $this->mysqli->query($sql);
        $row = $res->fetch_assoc();
        return (int)$row['max_hal'];
    }
}
?>