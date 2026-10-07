<?php

session_start();

//require_once("class.php");\
require_once("classSoal.php");
require_once("classJawaban.php");


$soal = new Soal();
$jawaban = new Jawaban();

if (isset($_POST['btnPlayAgain']) || isset($_GET['playagain'])) {
    $_SESSION['jawaban'] = array();
}

if (!isset($_SESSION['jawaban'])) {
    $_SESSION['jawaban'] = array();
}

$dataSemuaSoal = $soal->getAllQuestion();

$halamanTerakhir = 0;

while ($data = $dataSemuaSoal->fetch_assoc()) {
    if ($data['halaman_ke'] > $halamanTerakhir) {
        $halamanTerakhir = $data['halaman_ke'];
    }
}

if (isset($_GET['halaman'])) {
    $halaman_ke = $_GET['halaman'];
} else {
    $halaman_ke = 1;
}

$halaman_ke = (int) $halaman_ke;

if (isset($_POST['next'])) {

    $jawabanUser = $_POST['jawaban'];

    foreach ($jawabanUser as $idsoal => $idjawaban) {
        $_SESSION['jawaban'][$idsoal] = $idjawaban;
    }

    $halamanBerikutnya = $halaman_ke + 1;

    if ($halamanBerikutnya > $halamanTerakhir) {
        header("Location: kesimpulan.php");
        exit;
    }

    header("Location: index.php?halaman=" . $halamanBerikutnya);
    exit;
}

if (isset($_POST['previous'])) {

    $jawabanUser = $_POST['jawaban'];

    foreach ($jawabanUser as $idsoal => $idjawaban) {
        $_SESSION['jawaban'][$idsoal] = $idjawaban;
    }

    $halamanSebelumnya = $halaman_ke - 1;

    header("Location: index.php?halaman=" . $halamanSebelumnya);
    exit;
}

$dataSoal = $soal->getQuestion($halaman_ke);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Soal</title>
</head>
<body>

<form method="post" action="index.php?halaman=<?php echo $halaman_ke; ?>">

    <h1>Halaman Soal <?php echo $halaman_ke; ?></h1>

    <?php while ($data = $dataSoal->fetch_assoc()) { ?>

        <div>

            <h3>
                <?php echo $data['nomor']; ?>.
                <?php echo $data['pertanyaan']; ?>
            </h3>

            <?php

            $dataJawaban = $jawaban->getAnswerByQuestion($data['idsoal']);

            $listJawaban = array();

            while ($jawabanData = $dataJawaban->fetch_assoc()) {
                $listJawaban[] = $jawabanData;
            }

            shuffle($listJawaban);

            ?>

            <?php foreach ($listJawaban as $jawabanData) { ?>

                <p>
                    <input
                        type="radio"
                        name="jawaban[<?php echo $data['idsoal']; ?>]"
                        value="<?php echo $jawabanData['idjawaban']; ?>"
                        <?php
                        if (
                            isset($_SESSION['jawaban'][$data['idsoal']]) &&
                            $_SESSION['jawaban'][$data['idsoal']] == $jawabanData['idjawaban']
                        ) {
                            echo "checked";
                        }
                        ?>
                    >

                    <?php echo $jawabanData['isi_jawaban']; ?>
                </p>

            <?php } ?>

        </div>

    <?php } ?>

    <?php if ($halaman_ke > 1) { ?>

        <button type="submit" name="previous">Previous</button>

    <?php } ?>

    <button type="submit" name="next">Next</button>

</form>

</body>
</html>