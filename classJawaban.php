<?php
require_once "classKon.php";

class Jawaban extends Koneksi
{
    public function __construct()
    {
        parent::__construct();
    }

    //pke order by rand
    public function getAnswerByQuestion($idsoal)
    {
        $sql = "SELECT * FROM jawaban WHERE idsoal = ? ORDER BY RAND()";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idsoal);
        $stmt->execute();
        $res = $stmt->get_result();

        $data = array();
        while ($row = $res->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }

    public function getTrueAnswer($idsoal)
    {
        $sql = "SELECT * FROM jawaban WHERE idsoal = ? AND benarkah = 1";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idsoal);
        $stmt->execute();
        $res = $stmt->get_result();
        $data = $res->fetch_assoc();
        $stmt->close();
        return $data;
    }
}
?>