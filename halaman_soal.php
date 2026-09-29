<?php

// Memulai session
session_start();

// Memanggil class yang sudah dibuat oleh Orang 1
require_once("class.php");

// Membuat object dari class Soal dan Jawaban
$soal = new Soal();
$jawaban = new Jawaban();

// Mengambil nomor halaman dari URL
if (isset($_GET['halaman'])) {
    $halaman_ke = $_GET['halaman'];
} else {
    $halaman_ke = 1;
}

// Mengubah nilai halaman menjadi angka
$halaman_ke = (int) $halaman_ke;

// Mengambil soal berdasarkan halaman
$dataSoal = $soal->getQuestion($halaman_ke);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Soal</title>
</head>
<body>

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
                    >

                    <?php echo $jawabanData['isi_jawaban']; ?>
                </p>

            <?php } ?>

        </div>

    <?php } ?>

</body>
</html>