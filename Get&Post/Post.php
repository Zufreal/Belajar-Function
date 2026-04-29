<?php
//Menampung isi variable
include '../function/Function2.php';
include '../function/Function3.php';
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$a = $_POST['a'];
$b = $_POST['b'];
$c = $_POST['c'];
$hasil = $a * $b / $c;


Aritmatika($a,$b,$c);
TulisPesan($nama, $alamat);
?>