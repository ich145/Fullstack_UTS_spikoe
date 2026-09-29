<?php

// Memulai session
session_start();

// Memanggil class yang sudah dibuat oleh Orang 1
require_once("class.php");

// Membuat object dari class Soal dan Jawaban
$soal = new Soal();
$jawaban = new Jawaban();

// Mengambil semua soal untuk mengetahui halaman terakhir
$dataSemuaSoal = $soal->getAllQuestion();

// Menentukan halaman terakhir berdasarkan halaman_ke
$halamanTerakhir = 0;

while ($data = $dataSemuaSoal->fetch_assoc()) {

    if ($data['halaman_ke'] > $halamanTerakhir) {
        $halamanTerakhir = $data['halaman_ke'];
    }
}

// Mengambil nomor halaman dari URL
if (isset($_GET['halaman'])) {
    $halaman_ke = $_GET['halaman'];
} else {
    $halaman_ke = 1;
}

// Mengubah nilai halaman menjadi angka
$halaman_ke = (int) $halaman_ke;

// Mengecek apakah tombol Next ditekan
if (isset($_POST['next'])) {

    // Mengambil jawaban yang dipilih user
    $jawabanUser = $_POST['jawaban'];

    // Menyimpan jawaban user ke Session
    foreach ($jawabanUser as $idsoal => $idjawaban) {
        $_SESSION['jawaban'][$idsoal] = $idjawaban;
    }

    // Menentukan halaman berikutnya
    $halamanBerikutnya = $halaman_ke + 1;

    // Jika sudah berada di halaman terakhir,
    // pindah ke halaman kesimpulan
    if ($halamanBerikutnya > $halamanTerakhir) {

        header("Location: kesimpulan.php");
        exit;
    }

    // Jika belum halaman terakhir,
    // pindah ke halaman berikutnya
    header("Location: halaman_soal.php?halaman=" . $halamanBerikutnya);
    exit;
}

// Mengecek apakah tombol Previous ditekan
if (isset($_POST['previous'])) {

    // Mengambil jawaban yang dipilih user
    $jawabanUser = $_POST['jawaban'];

    // Menyimpan jawaban user ke Session
    foreach ($jawabanUser as $idsoal => $idjawaban) {
        $_SESSION['jawaban'][$idsoal] = $idjawaban;
    }

    // Menentukan halaman sebelumnya
    $halamanSebelumnya = $halaman_ke - 1;

    // Kembali ke halaman sebelumnya
    header("Location: halaman_soal.php?halaman=" . $halamanSebelumnya);
    exit;
}

// Mengambil soal berdasarkan halaman
$dataSoal = $soal->getQuestion($halaman_ke);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Soal</title>
</head>
<body>

<form method="post" action="halaman_soal.php?halaman=<?php echo $halaman_ke; ?>">

    <h1>Halaman Soal <?php echo $halaman_ke; ?></h1>

    <?php while ($data = $dataSoal->fetch_assoc()) { ?>

        <div>

            <!-- Menampilkan nomor dan pertanyaan -->
            <h3>
                <?php echo $data['nomor']; ?>.
                <?php echo $data['pertanyaan']; ?>
            </h3>

            <?php

            // Mengambil pilihan jawaban berdasarkan id soal
            $dataJawaban = $jawaban->getAnswerByQuestion($data['idsoal']);

            // Menyiapkan array untuk menampung pilihan jawaban
            $listJawaban = array();

            while ($jawabanData = $dataJawaban->fetch_assoc()) {
                $listJawaban[] = $jawabanData;
            }

            // Mengacak urutan pilihan jawaban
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

        <!-- Tombol Previous hanya muncul jika bukan halaman pertama -->
        <button type="submit" name="previous">Previous</button>

    <?php } ?>

    <!-- Tombol Next -->
    <button type="submit" name="next">Next</button>

</form>


</body>
</html>