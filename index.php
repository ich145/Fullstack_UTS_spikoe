<?php
session_start();

// Reset session jika tombol Play Again diklik
if (isset($_POST['btnPlayAgain']) || isset($_GET['playagain'])) {
    unset($_SESSION['jawaban']);
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['jawaban'])) {
    $_SESSION['jawaban'] = array();
}

require_once "classSoal.php";
require_once "classJawaban.php";

$soal = new Soal();
$jawaban = new Jawaban();

$halamanTerakhir = $soal->getHalamanTerakhir();
$halaman_ke = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;

if (isset($_POST['next'])) {
    if (isset($_POST['jawaban'])) {
        foreach ($_POST['jawaban'] as $idsoal => $idjawaban) {
            $_SESSION['jawaban'][$idsoal] = $idjawaban;
        }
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
    if (isset($_POST['jawaban'])) {
        foreach ($_POST['jawaban'] as $idsoal => $idjawaban) {
            $_SESSION['jawaban'][$idsoal] = $idjawaban;
        }
    }

    $halamanSebelumnya = $halaman_ke - 1;
    header("Location: index.php?halaman=" . $halamanSebelumnya);
    exit;
}

$listSoal = $soal->getQuestion($halaman_ke);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Soal</title>
    <style>
        body { font-family: sans-serif; margin: 20px; line-height: 1.5; }
        .soal-item { margin-bottom: 20px; }
        button { cursor: pointer; padding: 5px 12px; }
    </style>
</head>
<body>

<form method="post" action="index.php?halaman=<?php echo $halaman_ke; ?>">

    <h1>Halaman Soal <?php echo $halaman_ke; ?></h1>

    <?php foreach ($listSoal as $data) { ?>
        <div class="soal-item">
            <h3>
                <?php echo $data['nomor']; ?>.
                <?php echo $data['pertanyaan']; ?>
            </h3>

            <?php $listJawaban = $jawaban->getAnswerByQuestion($data['idsoal']); ?>

            <?php foreach ($listJawaban as $jawabanData) { ?>
                <p>
                    <label>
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
                    </label>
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