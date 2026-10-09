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
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.5; }
        .benar { color: green; }
        .salah { color: red; }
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

    // Menggunakan pembanding sederhana != dan != null menggantikan !==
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

// Rumus skor akhir (1 nomor benar = 10 poin)
$skorAkhir = $jumlahBenar * 10;

echo "<b>Skor Akhir : " . $skorAkhir . "</b><br><br>";
?>

<a href="index.php?playagain=1">PLAY AGAIN</a>

</body>
</html>