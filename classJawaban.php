<?php
require_once "classKon.php";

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