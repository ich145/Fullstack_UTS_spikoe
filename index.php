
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

// Fungsi untuk menampilkan soal
function tampilkanSoal($halaman_ke, $soal, $jawaban)
{
    $listSoal = $soal->getQuestion($halaman_ke);
    ?>

    <h1>Halaman Soal <?php echo $halaman_ke; ?></h1>

    <div class="daftar-soal">

        <?php foreach ($listSoal as $data) { ?>

            <div class="soal-item">

                <h3>
                    <?php echo $data['nomor']; ?>.
                    <?php echo $data['pertanyaan']; ?>
                </h3>

                <?php
                $listJawaban = $jawaban->getAnswerByQuestion($data['idsoal']);
                ?>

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

    </div>

    <?php if ($halaman_ke > 1) { ?>
        <button type="button" id="previous">Previous</button>
    <?php } ?>

    <button type="button" id="next">Next</button>

    <?php
}

// Proses AJAX
if (isset($_POST['ajax'])) {

    // Simpan jawaban ke Session
    if (isset($_POST['jawaban'])) {
        foreach ($_POST['jawaban'] as $idsoal => $idjawaban) {
            $_SESSION['jawaban'][$idsoal] = $idjawaban;
        }
    }

    $halaman_ke = (int)$_POST['halaman'];

    if ($_POST['aksi'] == "next") {

        $halaman_ke++;

        // Jika sudah halaman terakhir
        if ($halaman_ke > $halamanTerakhir) {
            echo "SELESAI";
            exit;
        }

    } else if ($_POST['aksi'] == "previous") {

        $halaman_ke--;
    }

    tampilkanSoal($halaman_ke, $soal, $jawaban);
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Halaman Soal</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: sans-serif;
            margin: 20px;
            line-height: 1.5;
        }

        /* Layar lebar: 3 kolom */
        .daftar-soal {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .soal-item {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 20px;
            background-color: #f9f9f9;
        }

        .soal-item h3 {
            margin-top: 0;
        }

        button {
            cursor: pointer;
            padding: 8px 16px;
            margin-top: 20px;
        }

        /* Layar sedang: 2 kolom */
        @media screen and (max-width: 900px) {
            .daftar-soal {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Layar kecil: 1 kolom */
        @media screen and (max-width: 600px) {
            .daftar-soal {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

    <form id="formSoal">

        <div id="kontenSoal">

            <?php tampilkanSoal($halaman_ke, $soal, $jawaban); ?>

        </div>

    </form>

    <script>

        var halamanSekarang = <?php echo $halaman_ke; ?>;

        function pindahHalaman(aksi) {

            $.post("index.php",
                $("#formSoal").serialize() +
                "&ajax=1&aksi=" + aksi +
                "&halaman=" + halamanSekarang
            )

            .done(function(data) {

                data = $.trim(data);

                if (data == "SELESAI") {

                    window.location.href = "kesimpulan.php";

                } else {

                    if (aksi == "next") {
                        halamanSekarang++;
                    } else {
                        halamanSekarang--;
                    }

                    $("#kontenSoal").html(data);

                }

            });
        }

        // Tombol Next
        $("#formSoal").on("click", "#next", function() {
            pindahHalaman("next");
        });

        // Tombol Previous
        $("#formSoal").on("click", "#previous", function() {
            pindahHalaman("previous");
        });

    </script>

</body>
</html>
