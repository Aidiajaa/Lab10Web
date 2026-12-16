const API_URL = '/Lab10Web/api/artikel.php';

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;

            // Tombol Edit
            const btnEdit = document.createElement('button');
            btnEdit.type = 'button';
            btnEdit.textContent = 'Edit';
            btnEdit.style.marginRight = '8px';
            btnEdit.addEventListener('click', () => mulaiEdit(artikel));

            // Tombol Hapus
            const btnHapus = document.createElement('button');
            btnHapus.type = 'button';
            btnHapus.textContent = 'Hapus';
            btnHapus.addEventListener('click', () => hapusArtikel(artikel.id));

            item.append(judul, isi, btnEdit, btnHapus);
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

function mulaiEdit(artikel) {
    document.getElementById('artikel-id').value = artikel.id;
    document.getElementById('judul').value = artikel.judul;
    document.getElementById('isi').value = artikel.isi;

    document.getElementById('form-title').textContent = `Edit Artikel #${artikel.id}`;
    document.getElementById('btn-submit').textContent = 'Update Artikel';
    document.getElementById('btn-batal').style.display = 'inline-block';
    document.getElementById('pesan-api').textContent = '';
}

function resetFormEdit() {
    document.getElementById('form-artikel').reset();
    document.getElementById('artikel-id').value = '';

    document.getElementById('form-title').textContent = 'Tambah Artikel (Fetch API)';
    document.getElementById('btn-submit').textContent = 'Simpan Artikel';
    document.getElementById('btn-batal').style.display = 'none';
}

async function hapusArtikel(id) {
    if (!confirm('Yakin ingin menghapus artikel ini?')) return;

    const pesan = document.getElementById('pesan-api');
    pesan.textContent = 'Menghapus data...';

    try {
        const response = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
            method: 'DELETE'
        });

        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        if (document.getElementById('artikel-id').value === String(id)) {
            resetFormEdit();
        }

        pesan.textContent = result.message;
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();

    const form = document.getElementById('form-artikel');
    const btnBatal = document.getElementById('btn-batal');

    btnBatal.addEventListener('click', () => {
        resetFormEdit();
        document.getElementById('pesan-api').textContent = '';
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const id = document.getElementById('artikel-id').value;
        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };

        const pesan = document.getElementById('pesan-api');
        pesan.textContent = 'Mengirim data...';

        const isEdit = id !== '';
        const url = isEdit ? `${API_URL}?id=${encodeURIComponent(id)}` : API_URL;
        const method = isEdit ? 'PUT' : 'POST';

        try {
            const response = await fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }

            pesan.textContent = result.message;
            resetFormEdit();
            await loadArtikel();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });
});