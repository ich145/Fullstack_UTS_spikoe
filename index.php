<?php

// Memulai session
session_start();

// Jika user belum mulai quiz, kosongkan session jawaban
if (!isset($_SESSION['jawaban'])) {
    $_SESSION['jawaban'] = array();
}

// Mulai dari halaman soal pertama
header("Location: halaman_soal.php?halaman=1");
exit;

?>