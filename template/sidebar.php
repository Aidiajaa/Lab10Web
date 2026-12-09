<nav style="margin-bottom: 15px;">
    <?php if (Auth::check()): ?>
        <a href="/Lab10Web/dashboard/index">Dashboard</a> |
        <a href="/Lab10Web/profil/index">Profil</a> |
        <a href="/Lab10Web/barang/index">Data Barang</a> |
        <a href="/Lab10Web/barang/tambah">Tambah Barang</a> |
        <a href="/Lab10Web/artikel/index">Artikel</a> |
        <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
            <a href="/Lab10Web/admin/kelola">Kelola Admin</a> |
        <?php endif; ?>
        <a href="/Lab10Web/auth/logout">Logout</a>
    <?php else: ?>
        <a href="/Lab10Web/barang/index">Data Barang</a> |
        <a href="/Lab10Web/artikel/index">Artikel</a> |
        <a href="/Lab10Web/auth/login">Login</a> |
        <a href="/Lab10Web/auth/register">Registrasi</a>
    <?php endif; ?>
</nav>