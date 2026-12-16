<h2 id="form-title">Tambah Artikel (Fetch API)</h2>
<form id="form-artikel">
    <input type="hidden" id="artikel-id" value="">

    <div>
        <label for="judul">Judul</label><br>
        <input type="text" id="judul" required>
    </div>
    <div>
        <label for="isi">Isi</label><br>
        <textarea id="isi" required></textarea>
    </div>
    <button type="submit" id="btn-submit">Simpan Artikel</button>
    <button type="button" id="btn-batal" style="display: none;">Batal Edit</button>
</form>
<p id="pesan-api" aria-live="polite"></p>

<hr>

<h2>Daftar Artikel dari API</h2>
<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/Lab10Web/assets/js/artikel-api.js" defer></script>