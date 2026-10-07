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
</head>
<body>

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

    if ($idJawabanUser !== null && $idJawabanUser == $jawabanBenar['idjawaban']) {
        $jumlahBenar++;
        $benar = true;
    } else {
        $benar = false;
    }

    // Tampilkan nomor dan pertanyaan (teks cetak tebal)
    echo "<b>" . $data['nomor'] . ". " . $data['pertanyaan'] . "</b><br>";

    // Tampilkan jawaban user
    echo "Jawaban user : " . $isiJawabanUser;

    if ($benar) {
        echo " <span style='color:green;'>(benar)</span><br>";
    } else {
        echo " <span style='color:red;'>(salah)</span><br>";
        echo "Jawaban benar : " . $jawabanBenar['isi_jawaban'] . "<br>";
    }

    echo "<hr>";
}

// Hitung Skor Akhir
$skorAkhir = ($totalSoal > 0) ? ($jumlahBenar / $totalSoal) * 100 : 0;

echo "<b>Skor Akhir : " . $skorAkhir . "</b><br><br>";
?>

<a href="index.php?playagain=1">PLAY AGAIN</a>

</body>
</html>