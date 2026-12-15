<?php

class Buku {

    private static $jumlahDibuat = 0;

    public $judul;
    public $statusPeminjaman = false;

    public function __construct($judul) {
        $this->judul = $judul;
        self::$jumlahDibuat++;
    }

    // Static Method validasi judul
    public static function judulValid($judul) {
        return !empty(trim($judul));
    }

    // Static Method jumlah buku
    public static function getJumlahDibuat() {
        return self::$jumlahDibuat;
    }

    // Method peminjaman buku
    public function pinjamBuku() {
        $this->statusPeminjaman = true;
    }
}