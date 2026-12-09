<?php
Auth::requireRole("admin");
$user = Auth::user();
?>
<h2>Halaman Kelola Admin</h2>
<p>Selamat datang Admin, <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
<p>Halaman ini hanya bisa diakses oleh pengguna dengan role <strong>admin</strong>.</p>
<p><a href="/Lab10Web/dashboard/index">Kembali ke Dashboard</a></p>