<?php
session_start();

// ========================================
// DATA SEMENTARA
// ========================================

// GANTI dengan class milik kelompok
include "soal.php";
include "jawaban.php";

// GANTI nama session jika temanmu sudah menentukan
$jawabanUser = $_SESSION['jawaban'];
$jumlahBenar = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kesimpulan</title>
</head>
<body>
    
</body>
</html>