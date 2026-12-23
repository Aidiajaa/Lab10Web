<section class="container">
    <h2>Daftar Artikel</h2>
    <p>
        <a href="/Lab10Web/artikel/tambah">Tambah Artikel</a> |
        <a href="/Lab10Web/artikel/api-demo">Kelola Artikel (API Demo)</a>
    </p>

    <label for="keyword">Cari artikel</label>
    <input
        type="search"
        id="keyword"
        placeholder="Ketik judul artikel..."
        autocomplete="off"
    >

    <p id="status" aria-live="polite"></p>
    <div id="article-list"></div>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
</section>

<script src="/Lab10Web/assets/js/artikel-list.js" defer></script>