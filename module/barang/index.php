<?php
$db = new Database();
$daftarBarang = $db->getAllBarang();
?>

<h2>Data Barang</h2>
<a href="/lab10_php_oop/barang/tambah">Tambah Barang</a>

<table>
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Jual</th>
        <th>Harga Beli</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php if (count($daftarBarang) > 0): ?>
        <?php foreach ($daftarBarang as $row): ?>
            <tr>
                <td>
                    <?php if (!empty($row['gambar'])): ?>
                        <img src="/lab10_php_oop/<?= htmlspecialchars($row['gambar'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php else: ?>
                        <span>-</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['harga_jual'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['harga_beli'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['stok'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="/lab10_php_oop/barang/ubah?id=<?= (int)$row['id_barang'] ?>">Ubah</a>
                    <a href="/lab10_php_oop/barang/hapus?id=<?= (int)$row['id_barang'] ?>"
                       onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="7">Belum ada data</td>
        </tr>
    <?php endif; ?>
</table>