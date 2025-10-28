<?php
try {
    // buat koneksi dengan database universitas
    $dbh = new PDO('mysql:host=localhost;dbname=universitas', "root", "");
    
    // set error mode
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Jangan tutup koneksi di sini!
    // $dbh = null;  ← hapus baris ini
}
catch (PDOException $e) {
    print "Koneksi atau query bermasalah: " . $e->getMessage() . "<br/>";
    die();
}
?>