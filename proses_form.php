<?php
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

$nama = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$pass = $_POST["pass"] ?? "";
$tglLahir = $_POST["tgl_lahir"] ?? "";
$jenisKelamin = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$hobi = $_POST["hobi"] ?? [];
$alamat = $_POST["alamat"] ?? "";

$labelJK = ($jenisKelamin === "L") ? "Laki-laki" : (($jenisKelamin === "P") ? "Perempuan" : "-");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Input Form</title>
</head>
<body>
    <h2>Data Mahasiswa yang Dikirim (POST)</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Field</th>
            <th>Nilai Input</th>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td><?= e($nama) ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?= e($email) ?></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><?= str_repeat("*", strlen($pass)) ?> (<?= strlen($pass) ?> karakter)</td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td><?= e($tglLahir) ?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td><?= e($labelJK) ?></td>
        </tr>
        <tr>
            <td>Agama</td>
            <td><?= e($agama) ?></td>
        </tr>
        <tr>
            <td>Hobi (Multi-Checkbox)</td>
            <td>
                <?php if (is_array($hobi) && count($hobi) > 0): ?>
                    <?= e(implode(", ", $hobi)) ?>
                <?php else: ?>
                    <em>Tidak ada hobi yang dipilih</em>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td>Alamat Lengkap</td>
            <td><?= nl2br(e($alamat)) ?></td>
        </tr>
    </table>

    <p><a href="form_input.php">&laquo; Kembali ke Form</a></p>
</body>
</html>