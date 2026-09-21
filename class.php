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

class Jawaban extends Koneksi
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getAnswerByQuestion($idsoal)
    {
        $sql = "SELECT * FROM jawaban WHERE idsoal = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idsoal);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getTrueAnswer($idsoal)
    {
        $sql = "SELECT * FROM jawaban WHERE idsoal = ? AND benarkah = 1";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idsoal);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->fetch_assoc();
    }
}
?>