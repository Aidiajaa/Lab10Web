<?php
require_once __DIR__ . '/class/Database.php';

function e($val)
{
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
}

echo "<h2>Pengujian Class Database (Latihan 3)</h2>";

// Poin 2: Instansiasi class Database dan uji koneksi
try {
    $db = new Database();
    echo "<p><strong>1. Uji Koneksi:</strong> Koneksi database berhasil.</p>";
} catch (RuntimeException $e) {
    die("<p><strong>1. Uji Koneksi:</strong> " . e($e->getMessage()) . "</p>");
}

// Bersihkan data uji lama agar halaman aman di-refresh berkali-kali saat testing
$db->query("DELETE FROM users WHERE email IN ('andi@example.com', 'budi@example.com')");

// Poin 4 & 5: Uji operasi INSERT dengan prepared statement
echo "<h3>2. Uji Insert Data</h3>";
$insert1 = $db->insertUser("Andi Pratama", "andi@example.com");
echo $insert1
    ? "<p>Insert Andi Pratama: <strong>Berhasil disimpan.</strong></p>"
    : "<p>Insert Andi Pratama: <strong>Gagal disimpan.</strong></p>";

$insert2 = $db->insertUser("Budi Santoso", "budi@example.com");
echo $insert2
    ? "<p>Insert Budi Santoso: <strong>Berhasil disimpan.</strong></p>"
    : "<p>Insert Budi Santoso: <strong>Gagal disimpan.</strong></p>";

// Poin 3: Membaca seluruh data user setelah insert
echo "<h3>3. Data Seluruh User (Setelah Insert)</h3>";
$users = $db->getAllUsers();
$idBudi = null;

echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>ID</th><th>Nama</th><th>Email</th></tr>";
foreach ($users as $user) {
    echo "<tr>";
    echo "<td>" . e($user['id']) . "</td>";
    echo "<td>" . e($user['nama']) . "</td>";
    echo "<td>" . e($user['email']) . "</td>";
    echo "</tr>";

    if ($user['email'] === 'budi@example.com') {
        $idBudi = (int)$user['id'];
    }
}
echo "</table>";

// Poin 4 & 5: Uji operasi DELETE dengan prepared statement
echo "<h3>4. Uji Delete Data</h3>";
if ($idBudi !== null) {
    $delete = $db->deleteUser($idBudi);
    echo $delete
        ? "<p>Delete user ID {$idBudi} (Budi Santoso): <strong>Berhasil dihapus.</strong></p>"
        : "<p>Delete user ID {$idBudi}: <strong>Gagal dihapus.</strong></p>";
}

// Tampilkan ulang data untuk membuktikan data benar-benar terhapus
echo "<h3>5. Data Seluruh User (Setelah Delete)</h3>";
$usersSetelahHapus = $db->getAllUsers();

echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>ID</th><th>Nama</th><th>Email</th></tr>";
foreach ($usersSetelahHapus as $user) {
    echo "<tr>";
    echo "<td>" . e($user['id']) . "</td>";
    echo "<td>" . e($user['nama']) . "</td>";
    echo "<td>" . e($user['email']) . "</td>";
    echo "</tr>";
}
echo "</table>";

$db->close();
?>