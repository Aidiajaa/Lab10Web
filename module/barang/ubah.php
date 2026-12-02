<?php
$db = new Database();
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $nama = trim($_POST["nama"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $hargaJual = (float)($_POST["harga_jual"] ?? 0);
    $hargaBeli = (float)($_POST["harga_beli"] ?? 0);
    $stok = (int)($_POST["stok"] ?? 0);
    $gambar = null;

    if (isset($_FILES["file_gambar"]) && $_FILES["file_gambar"]["error"] === 0) {
        $filename = str_replace(" ", "_", basename($_FILES["file_gambar"]["name"]));
        $folderTujuan = __DIR__ . "/../../gambar/";
        if (!is_dir($folderTujuan)) {
            mkdir($folderTujuan, 0777, true);
        }
        $destination = $folderTujuan . $filename;
        if (move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $destination)) {
            $gambar = "gambar/" . $filename;
        }
    }

    if ($db->updateBarang($id, $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)) {
        header("Location: /lab10_php_oop/barang/index");
        exit;
    } else {
        $pesan = "Gagal memperbarui data barang.";
    }
}

$id = (int)($_GET["id"] ?? ($_POST["id"] ?? 0));
$data = $db->getBarangById($id);

if (!$data) {
    echo "<p>Error: Data barang tidak tersedia.</p>";
    return;
}

$form = new Form("/lab10_php_oop/barang/ubah", "Simpan", "multipart/form-data");
$form->addField("id", "", "hidden", [], false, $data["id_barang"]);
$form->addField("nama", "Nama Barang", "text", [], true, $data["nama"]);
$form->addField("kategori", "Kategori", "select", [
    "Komputer" => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone"
], true, $data["kategori"]);
$form->addField("harga_jual", "Harga Jual", "text", [], true, $data["harga_jual"]);
$form->addField("harga_beli", "Harga Beli", "text", [], true, $data["harga_beli"]);
$form->addField("stok", "Stok", "text", [], true, $data["stok"]);
$form->addField("file_gambar", "File Gambar", "file");
?>

<h2>Ubah Barang</h2>
<?php if ($pesan !== ""): ?>
    <p style="color: red;"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>