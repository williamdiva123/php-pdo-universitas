<?php
include 'koneksi.php';

$stmt = $dbh->query("SELECT * FROM tabel_admin");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Data Admin:</h3>";
foreach ($admins as $admin) {
echo "ID: {$admin['id']} - Nama: {$admin['nama']} - Email: {$admin['email']} - Password: {$admin['password']}<br>";

}
?>