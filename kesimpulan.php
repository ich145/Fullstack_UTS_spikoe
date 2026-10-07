<?php
session_start();
include "classJawaban.php";
include "classSoal.php";

$soal = new Soal();
$jawaban = new Jawaban();
$jawabanUser = $_SESSION['jawaban'];

$jumlahBenar = 0;
$totalSoal = 0;

$dataSoal = $soal->getAllQuestion();

while ($data = $dataSoal->fetch_assoc()) {

    $totalSoal++;

    $idSoal = $data['idsoal'];

    $dataJawaban = $jawaban->getAnswerByQuestion($idSoal);
    $jawabanBenar = $jawaban->getTrueAnswer($idSoal);

    $idJawabanUser = $jawabanUser[$idSoal];
    $isiJawabanUser = "";

    while ($jwb = $dataJawaban->fetch_assoc()) {
        if ($jwb['idjawaban'] == $idJawabanUser) {
            $isiJawabanUser = $jwb['isi_jawaban'];
        }
    }

    if ($idJawabanUser == $jawabanBenar['idjawaban']) {
        $jumlahBenar++;
        $benar = true;
    } else {
        $benar = false;
    }

    echo $data['nomor'] . ". ";
    echo $data['pertanyaan'] . "<br>";

    echo "Jawaban user : ";
    echo $isiJawabanUser;

    if ($benar) {
        echo " (benar)";
    } else {
        echo " (salah)<br>";
        echo "Jawaban benar : ";
        echo $jawabanBenar['isi_jawaban'];
    }

    echo "<br><br>";
}
$skorAkhir = $jumlahBenar * 10;
echo "Skor Akhir : " . $skorAkhir;
?>

<br><br>
<form method="POST" action="index.php">
    <button type="submit" name="btnPlayAgain">Play Again</button>
</form>