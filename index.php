<?php

require_once 'Buku.php';

echo "<h2>Pengujian Static Method PHP</h2>";

// Validasi judul benar
echo "Validasi judul benar: ";
var_dump(Buku::judulValid("Static Method"));
echo "<br><br>";

// Validasi judul kosong
echo "Validasi judul kosong: ";
var_dump(Buku::judulValid(" "));
echo "<br><br>";

// Membuat dua objek
$buku1 = new Buku("Belajar PHP");
$buku2 = new Buku("Belajar Laravel");

// Jumlah objek
echo "Jumlah buku dibuat: ";
echo Buku::getJumlahDibuat();
echo "<br><br>";

// Akses static property
echo "Akses static property: ";
echo Buku::getJumlahDibuat();
echo "<br><br>";

// State instance
$buku1->pinjamBuku();

echo "Status buku 1: ";
var_dump($buku1->statusPeminjaman);
echo "<br>";

echo "Status buku 2: ";
var_dump($buku2->statusPeminjaman);

?>