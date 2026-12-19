<?php
session_start();

require_once "classSoal.php";
require_once "classJawaban.php";

$soal = new Soal();
$jawaban = new Jawaban();

$jawabanUser = isset($_SESSION['jawaban']) ? $_SESSION['jawaban'] : array();

$jumlahBenar = 0;
$totalSoal = 0;

$listSoal = $soal->getAllQuestion();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Halaman Kesimpulan</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: sans-serif;
            margin: 20px;
            line-height: 1.6;
            font-size: 16px;
        }

        h1 {
            font-size: 28px;
        }

        .benar {
            color: green;
        }

        .salah {
            color: red;
        }

        @media screen and (max-width: 600px) {
            body {
                margin: 15px;
                font-size: 16px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<h1>Halaman Kesimpulan</h1>

<?php
foreach ($listSoal as $data) {
    $totalSoal++;
    $idSoal = $data['idsoal'];

    $dataJawaban = $jawaban->getAnswerByQuestion($idSoal);
    $jawabanBenar = $jawaban->getTrueAnswer($idSoal);

    $idJawabanUser = isset($jawabanUser[$idSoal]) ? $jawabanUser[$idSoal] : null;
    $isiJawabanUser = "Tidak dijawab";

    foreach ($dataJawaban as $jwb) {
        if ($jwb['idjawaban'] == $idJawabanUser) {
            $isiJawabanUser = $jwb['isi_jawaban'];
        }
    }

    if ($idJawabanUser != null && isset($jawabanBenar['idjawaban']) && $idJawabanUser == $jawabanBenar['idjawaban']) {
        $jumlahBenar++;
        $benar = true;
    } else {
        $benar = false;
    }

    echo "<b>" . $data['nomor'] . ". " . $data['pertanyaan'] . "</b><br>";
    echo "Jawaban user : " . $isiJawabanUser;

    if ($benar) {
        echo " <span class='benar'>(benar)</span><br>";
    } else {
        echo " <span class='salah'>(salah)</span><br>";
        $teksJawabanBenar = isset($jawabanBenar['isi_jawaban']) ? $jawabanBenar['isi_jawaban'] : '';
        echo "Jawaban benar : " . $teksJawabanBenar . "<br>";
    }

    echo "<hr>";
}

//skor akhir
$skorAkhir = $jumlahBenar * 10;

echo "<b>Skor Akhir : " . $skorAkhir . "</b><br><br>";
?>

<a href="index.php?playagain=1">PLAY AGAIN</a>

</body>
</html>