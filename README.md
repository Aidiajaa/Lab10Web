# Praktikum 13: Testing, Debugging, Evaluasi Performa, dan Usability

Repository ini merupakan lanjutan proyek **Lab10Web** dari Praktikum 10–12 (struktur OOP & routing, autentikasi/sesi, serta REST API JSON & Fetch/AJAX) dengan fokus pada pengujian kualitas aplikasi, evaluasi performa, pertanyaan refleksi, dan penambahan fitur **Pagination & Pencarian Data berbasis AJAX**.

## Identitas Mahasiswa
* **Nama:** Aidi Syahdan Firdaus
* **NIM:** 312510089
* **Kelas:** I251A
* **Mata Kuliah:** Pemrograman Web
* **Program Studi:** S1 Teknik Informatika — Universitas Pelita Bangsa

## Laporan Praktikum
Dokumentasi lengkap hasil pengujian, evaluasi performa, jawaban pertanyaan refleksi, dan bukti pengujian materi tambahan dapat dilihat pada Google Drive berikut:

* **Laporan PDF:** [PRAKTIKUM 13_AIDI_312510089.pdf](https://drive.google.com/file/d/1LEh0c1R4XNN-AdDyhWbnwsP39Zj71tfz/view?usp=sharing)

## Cakupan Praktikum 13

### 1. Pengujian Fungsional (Test Case)
Pengujian dijalankan pada lingkungan lokal menggunakan Apache dan MySQL/MariaDB di XAMPP dengan 10 skenario utama:
* Login valid
* Login tidak valid
* Akses tanpa sesi (pengalihan otomatis dari `dashboard/index` ke halaman login)
* Logout (sesi berakhir dan diarahkan kembali ke halaman login)
* Validasi form
* Create data
* Update data
* Delete data
* Pemanggilan API berhasil
* Penanganan API gagal

### 2. Evaluasi Performa & Refleksi
* Evaluasi performa dilakukan pada halaman **Login** dan halaman **Artikel**.
* Pembahasan 7 pertanyaan pemahaman/refleksi terkait pengujian fungsional vs nonfungsional, expected vs actual result, debugging frontend/backend/database/API, keamanan pesan error di produksi, indikator performa, evaluasi usability, dan *regression testing*.

### 3. Materi Tambahan: Pagination & Pencarian AJAX
Implementasi pagination sisi server (`LIMIT` & `OFFSET`, 10 data per halaman) dan pencarian asynchronous menggunakan **Fetch API** dengan jeda *debounce* pada modul artikel:
* Pembuatan endpoint pagination dan pencarian (`api/artikel-list.php`)
* Penyiapan halaman daftar artikel dan input pencarian (`module/artikel/index.php`)
* Pembuatan logika Fetch API dan debounce (`assets/js/artikel-list.js`)

Skenario pengujian fitur yang dicakup:
* Halaman pertama (10 data)
* Halaman berikutnya
* Halaman sebelumnya
* Pencarian cocok
* Pencarian tidak cocok
* Kata kunci kosong
* Request gagal

## Struktur File Utama
```text
Lab10Web/
├── api/
│   ├── artikel.php            # Endpoint REST API CRUD artikel
│   └── artikel-list.php       # Endpoint pagination & pencarian AJAX
├── assets/
│   └── js/
│       ├── artikel-api.js     # Fetch API CRUD (halaman api-demo)
│       └── artikel-list.js    # Fetch API, pagination & debounce
├── class/
│   └── Database.php           # Koneksi dan query database
├── module/
│   └── artikel/
│       ├── index.php          # Halaman daftar artikel (pagination & pencarian)
│       └── api-demo.php       # Halaman demo CRUD artikel berbasis Fetch API
├── .htaccess                  # Konfigurasi RewriteBase /Lab10Web/
├── config.php                 # Konfigurasi database (latihan1)
└── index.php                  # Router utama & proteksi sesi/role
```
# PRAKTIKUM PEMROGRAMAN WEB 10

**Nama :** Aidi Syahdan Firdaus  
**Nim :** 312510089  
**Kelas :** I251A

## Persiapam Praktikum

**Nyalakan apache dan mysql di xampp**

![Nyalakan apache dan mysql di xampp](assets/img/01-nyalakan-apache-dan-mysql-di-xampp.png)

**Buat folder lab10_php_oop di dalam htdocs**

![Buat folder lab10_php_oop di dalam htdocs](assets/img/02-buat-folder-lab10-php-oop-di-dalam-htdocs.png)

## Praktikum

### Class mobil

**Buat file mobil.php**

![Buat file mobil.php](assets/img/03-buat-file-mobil-php.png)

**Hasil di browser**

![Hasil di browser](assets/img/04-hasil-di-browser.png)

### Latihan 1 membuat class mahasiswa

**Code :**

![Code :](assets/img/05-code.png)

**Hasil di browser**

![Hasil di browser](assets/img/06-hasil-di-browser.png)

### Class libarary dan modularisasi

![Class libarary dan modularisasi](assets/img/07-class-libarary-dan-modularisasi.png)

### Membangun class form dinamis

**Implementasi form.php**

![Implementasi form.php](assets/img/08-implementasi-form-php.png)

**Gunakan class form dengan form_input.php**

![Gunakan class form dengan form_input.php](assets/img/09-gunakan-class-form-dengan-form-input-php.png)

**Hasil di browser**

![Hasil di browser](assets/img/10-hasil-di-browser.png)

### Latihan 2

**Update from.php**

![Update from.php](assets/img/11-update-from-php.png)

**Update form_input.php**

![Update form_input.php](assets/img/12-update-form-input-php.png)

**Buat file proses_form.php**

![Buat file proses_form.php](assets/img/13-buat-file-proses-form-php.png)

**Hasil di browser**

![Hasil di browser](assets/img/14-hasil-di-browser.png)

### Class Database dan konfigurasi koneksi

**Config.php**

![Config.php](assets/img/15-config-php.png)

**Database.php**

![Database.php](assets/img/16-database-php.png)

**Buat file test_database.php untuk mengetest**

![Buat file test_database.php untuk mengetest](assets/img/17-buat-file-test-database-php-untuk-mengetest.png)

**Hasil di browser**

![Hasil di browser](assets/img/18-hasil-di-browser.png)

### Latihan 3

**Upadate database.php**

![Upadate database.php](assets/img/19-upadate-database-php.png)

**Update test_database.php**

![Update test_database.php](assets/img/20-update-test-database-php.png)

**Hasil di browser**

![Hasil di browser](assets/img/21-hasil-di-browser.png)

**Jelaskan mengapa input tidak boleh di langsung di gabungkan ke string sql ?**

Menggabungkan input pengguna secara langsung ke dalam string query SQL sangat berbahaya karena membuka celah keamanan SQL Injection, di mana penyerang dapat menyisipkan sintaks SQL berbahaya untuk memanipulasi struktur query asli, mencuri data sensitif, hingga merusak atau menghapus isi database. Sebagai solusinya, operasi database harus menggunakan prepared statement yang memisahkan kerangka perintah SQL dengan nilai parameternya sehingga karakter khusus atau perintah di dalam input pengguna murni diperlakukan sebagai data biasa dan tidak pernah dieksekusi oleh database.

### Integrasi class form dan database

**Buat file tambah_user.php**

![Buat file tambah_user.php](assets/img/22-buat-file-tambah-user-php.png)

**Hasil di browser**

![Hasil di browser](assets/img/23-hasil-di-browser.png)

### Membangung kerangka aplikasi modular

![Membangung kerangka aplikasi modular](assets/img/24-membangung-kerangka-aplikasi-modular.png)

#### Template

**Header.php**

![Header.php](assets/img/25-header-php.png)

**Sidebar.php**

![Sidebar.php](assets/img/26-sidebar-php.png)

**Footer.php**

![Footer.php](assets/img/27-footer-php.png)

#### Artikel

**Index.php**

![Index.php](assets/img/28-index-php.png)

**Tambah.php**

![Tambah.php](assets/img/29-tambah-php.png)

**Ubah.php**

![Ubah.php](assets/img/30-ubah-php.png)

### Routing dan URL rewrite

**Isi .htaccess**

![Isi .htaccess](assets/img/31-isi-htaccess.png)

**Router index.php**

![Router index.php](assets/img/32-router-index-php.png)

#### Pengujian routing

**Artikel/index**

![Artikel/index](assets/img/33-artikel-index.png)

**Artikel/tambah**

![Artikel/tambah](assets/img/34-artikel-tambah.png)

**Artikel/ubah**

![Artikel/ubah](assets/img/35-artikel-ubah.png)

**Admin/rahasia**

![Admin/rahasia](assets/img/36-admin-rahasia.png)

### Tugas integrasi utama

Salin folder project sebelumnya , lalu buat folder barang di dalam module dan isi dengan file dari project sebelumnya

![Salin folder project sebelumnya , lalu buat folder barang di dalam module dan isi dengan file dari project sebelumnya](assets/img/37-salin-folder-project-sebelumnya-lalu-buat-folder-bar.png)

**Update config.php**

![Update config.php](assets/img/38-update-config-php.png)

**Update form.php**

![Update form.php](assets/img/39-update-form-php.png)

![Update form.php](assets/img/40-update-form-php.png)

**Update database.php**

![Update database.php](assets/img/41-update-database-php.png)

![Update database.php](assets/img/42-update-database-php.png)

#### Update template

**Header.php**

![Header.php](assets/img/43-header-php.png)

**Sidebar.php**

![Sidebar.php](assets/img/44-sidebar-php.png)

**Footer.php**

![Footer.php](assets/img/45-footer-php.png)

**Barang/index.php**

![Barang/index.php](assets/img/46-barang-index-php.png)

**Barang/tambah.php**

![Barang/tambah.php](assets/img/47-barang-tambah-php.png)

**Barang/ubah.php**

![Barang/ubah.php](assets/img/48-barang-ubah-php.png)

**Hapus.php**

![Hapus.php](assets/img/49-hapus-php.png)

**Update router index.php**

![Update router index.php](assets/img/50-update-router-index-php.png)

#### Hasil di browser

**Barang/index**

![Barang/index](assets/img/51-barang-index.png)

**Barang/tambah**

![Barang/tambah](assets/img/52-barang-tambah.png)

**Barang/ubah**

![Barang/ubah](assets/img/53-barang-ubah.png)

**Test hapus (yang di hapus ram)**

![Test hapus (yang di hapus ram)](assets/img/54-test-hapus-yang-di-hapus-ram.png)

## Pertanyaan Pemahaman

1. Perbedaan class dan object: Class adalah cetak biru (blueprint) yang mendefinisikan struktur data (property) dan perilaku (method), sedangkan object adalah perwujudan nyata (instance) yang dibuat dari class tersebut. Contoh: class Mobil adalah cetak birunya, sedangkan $mobilA = new Mobil(); adalah object-nya.

2. Fungsi dan waktu eksekusi __construct(): Constructor berfungsi melakukan inisialisasi awal pada object, seperti mengisi nilai awal property atau membuka koneksi database. Methodconstruct() dijalankan secara otomatis tepat saat object diinstansiasi menggunakan operator new.

3. Perbedaan public, private, dan protected: public mengizinkan property atau method diakses dari luar maupun dalam class; private membatasi akses hanya dari dalam class yang mendeklarasikannya; sedangkan protected mengizinkan akses dari dalam class itu sendiri beserta class turunannya (inheritance).

4. Fungsi $this: Variabel $this berfungsi sebagai referensi yang menunjuk ke instance object yang sedang aktif memanggil method tersebut, sehingga kode di dalam method dapat mengakses atau mengubah property dan method milik object itu sendiri.

5. Mengapa class library tidak langsung menghasilkan halaman saat dibuka: Karena file class library (seperti Form.php atau Database.php) hanya berisi deklarasi definisi class tanpa perintah instansiasi object (new) maupun pemanggilan method pencetak output. File tersebut dirancang untuk dimuat menggunakan require_once dan dipakai ulang oleh halaman aplikasi lain.

6. Alur penggunaan class Form: Pertama, muat file class lewat require_once dan buat object baru dengan menentukan tujuan action serta teks tombol submit ($form = new Form(...)). Kedua, daftarkan seluruh input yang dibutuhkan melalui method $form->addField(...). Terakhir, panggil $form->displayForm() di dalam body HTML untuk merender form menjadi tabel HTML.

7. Tanggung jawab class Database: Mengelola koneksi ke server MySQL/MariaDB, mengatur charset komunikasi data, serta menyediakan method terpusat untuk menjalankan query dan operasi CRUD (create, read, update, delete) secara aman menggunakan prepared statement.

8. Alasan pemisahan konfigurasi koneksi dari class Database: Agar kredensial database (host, username, password, db_name) mudah disesuaikan tanpa harus mengubah kode logika di dalam class Database, menjaga modularitas, serta mencegah terbawanya kredensial sensitif ke repository publik.

9. Perbedaan module dan template: Direktori module/ berisi file halaman dan logika spesifik tiap fitur aplikasi (seperti daftar, tambah, dan ubah data), sedangkan direktori template/ berisi komponen tata letak (layout) antarmuka yang dipakai bersama di seluruh halaman (seperti header.php, sidebar.php, dan footer.php).

10. Fungsi index.php sebagai front controller: Menjadi gerbang masuk tunggal (single entry point) aplikasi yang menerima semua permintaan URL, memuat class library, memetakan segmen path URL ke file modul yang sesuai melalui router, dan membungkusnya dengan komponen template.

11. Cara .htaccess meneruskan URL ke index.php: Melalui modul mod_rewrite Apache, RewriteCond memeriksa apakah URL yang diminta bukan file (!-f) atau direktori fisik (!-d) di server; jika bukan, RewriteRule ^(.*)$ index.php/$1 [QSA,L] meneruskan path tersebut secara internal ke index.php sebagai PATH_INFO tanpa mengubah tampilan URL di browser.

12. Alasan router memerlukan whitelist route: Untuk mencegah celah keamanan pemanggilan file sembarangan dari server akibat membentuk path file langsung dari input URL pengguna, sekaligus memastikan URL yang tidak terdaftar ditangani dengan halaman error 404.

13. Risiko SQL injection dan peran prepared statement: SQL injection memungkinkan penyerang menyisipkan sintaks SQL berbahaya ke dalam input untuk memanipulasi query asli, mencuri data sensitif, hingga merusak atau menghapus tabel database. Prepared statement (prepare() dan bind_param()) memisahkan kerangka perintah SQL dari nilai inputnya sehingga karakter khusus dalam input pengguna murni diperlakukan sebagai data biasa dan tidak pernah dieksekusi sebagai kode query.

14. Alur request browser hingga konten modul ditampilkan: Browser mengirim request URL ke server; Apache menerapkan aturan rewrite di .htaccess untuk mengarahkan request ke index.php; front controller index.php memuat class library, membaca path URL, dan mencocokkannya dengan whitelist $routes; index.php kemudian memuat template/header.php (serta sidebar.php), menjalankan file modul yang dipilih (yang memakai class Form dan Database), menutupnya dengan template/footer.php, lalu mengirim hasil akhir HTML ke browser.

---

# PRAKTIKUM PEMROGRAMAN WEB 11

**Nama :** Aidi Syahdan Firdaus  
**Nim :** 312510089  
**Kelas :** I251A

## Persiapan Praktikum

**Nyalakan apache dan mysql di xampp**

![Nyalakan apache dan mysql di xampp](assets/img/55-nyalakan-apache-dan-mysql-di-xampp.png)

**Buat branch khusus praktikum 11**

![Buat branch khusus praktikum 11](assets/img/56-buat-branch-khusus-praktikum-11.png)

## Praktikum

### Base struktur direktori

![Base struktur direktori](assets/img/57-base-struktur-direktori.png)

### Menambahkan password_hash dan role pada table users

**Tambahkan password_hash dan role di table users sebelumnya**

![Tambahkan password_hash dan role di table users sebelumnya](assets/img/58-tambahkan-password-hash-dan-role-di-table-users-sebelumnya.png)

### Memperluas class database

**Perluas class database (class/database.php)**

![Perluas class database (class/database.php)](assets/img/59-perluas-class-database-class-database-php.png)

### Class Auth

**Isi class/auth.php**

![Isi class/auth.php](assets/img/60-isi-class-auth-php.png)

### Routing

**Perbarui routing(index.php)**

![Perbarui routing(index.php)](assets/img/61-perbarui-routing-index-php.png)

### Dashboard

**Isi module/dashboard/index.php**

![Isi module/dashboard/index.php](assets/img/62-isi-module-dashboard-index-php.png)

### Logout

**Isi module/auth/logout.php**

![Isi module/auth/logout.php](assets/img/63-isi-module-auth-logout-php.png)

### Navigasi

**Menyuasaikan navigasi template(template/sidebar.php)**

![Menyuasaikan navigasi template(template/sidebar.php)](assets/img/64-menyesuaikan-navigasi-template-template-sidebar-php.png)

## Pengujian

**Register (http://localhost/Lab10Web/auth/register)**

![Register](assets/img/65-register.png)

**Login (http://localhost/Lab10Web/auth/login)**

![Login](assets/img/66-login.png)

**Dashboard (http://localhost/Lab10Web/dashboard/index)**

![Dashboard](assets/img/67-dashboard.png)

**Pengujian hash password**

![Pengujian hash password](assets/img/68-pengujian-hash-password.png)

## Pengayaan role

**Buat folder admin di dalam folder module lalu buat file Kelola.php di dalamnya**

![Buat folder admin di dalam folder module lalu buat file Kelola.php di dalamnya](assets/img/69-buat-folder-admin-dan-kelola-php.png)

**Tambahkan di dalam array $routes**

![Tambahkan di dalam array $routes](assets/img/70-tambahkan-admin-kelola-di-array-routes.png)

**Menerapkan pembatasan hak akses**

![Menerapkan pembatasan hak akses](assets/img/71-menerapkan-pembatasan-hak-akses.png)

### Uji penolakan

**Pertama login dengan akun yang role nya user**

![Pertama login dengan akun yang role nya user](assets/img/72-pertama-login-dengan-akun-role-user.png)

**Lalu buka Lab10Web/admin/kelola hasilnya akses akan di tolak**

![Lalu buka Lab10Web/admin/kelola hasilnya akses akan di tolak](assets/img/73-buka-admin-kelola-akses-ditolak.png)

**Buat akunnya terlebih dahulu**

![Buat akunnya terlebih dahulu](assets/img/74-buat-akunnya-terlebih-dahulu.png)

**Lalu set sebagai admin**

![Lalu set sebagai admin](assets/img/75-lalu-set-sebagai-admin.png)

**Login seperti tadi lalu masuk ke admin/kelola, hasilnya berhasil masuk**

![Login seperti tadi lalu masuk ke admin/kelola, hasilnya berhasil masuk](assets/img/76-login-lalu-masuk-admin-kelola-berhasil.png)

## Membuat halaman profil(nama, email, role dari session)

**Buat folder baru dengan nama profil lalu di dalamnya buat folder index.php**

![Buat folder baru dengan nama profil lalu di dalamnya buat folder index.php](assets/img/77-buat-folder-profil-dan-index-php.png)

**Tambahkan di dalam array $routes**

![Tambahkan di dalam array $routes](assets/img/78-tambahkan-profil-di-array-routes.png)

**Tambahkan di dalam array $protectedRoutes**

![Tambahkan di dalam array $protectedRoutes](assets/img/79-tambahkan-profil-di-protectedroutes.png)

**Update navigasi (template/sidebar.php)**

![Update navigasi (template/sidebar.php)](assets/img/80-update-navigasi-template-sidebar-php.png)

**Hasil di browser**

![Hasil di browser](assets/img/81-hasil-di-browser.png)

---

# PRAKTIKUM PEMROGRAMAN WEB 12

**Nama :** Aidi Syahdan Firdaus  
**Nim :** 312510089  
**Kelas :** I251A

## Persiapan Praktikum

**Nyalakan web server dan mysql di xampp**

![Nyalakan web server dan mysql di xampp](assets/img/82-nyalakan-web-server-dan-mysql-di-xampp.png)

**Buat table artikel di database latihan1**

![Buat table artikel di database latihan1](assets/img/83-buat-table-artikel-di-database-latihan1.png)

## Praktikum

### Membuat endpoint GET

**Membuat endpoint get (api/artikel.php)**

![Membuat endpoint get (api/artikel.php)](assets/img/84-membuat-endpoint-get-api-artikel-php.png)

**Tambahkan function baru di class database**

![Tambahkan function baru di class database](assets/img/85-tambahkan-function-baru-di-class-database.png)

**Pengujian endpoint**

![Pengujian endpoint](assets/img/86-pengujian-endpoint.png)

### Mengambil data dengan fetch

**assets/js/artikel-api.js**

![assets/js/artikel-api.js](assets/img/87-assets-js-artikel-api-js.png)

**Buat halaman pemanggil api (module/artikel/api-demo.php)**

![Buat halaman pemanggil api (module/artikel/api-demo.php)](assets/img/88-buat-halaman-pemanggil-api-api-demo-php.png)

**Tambahkan di array $routes (index.php)**

![Tambahkan di array $routes (index.php)](assets/img/89-tambahkan-di-array-routes-index-php.png)

**Pengujian halaman pemanggilnya**

![Pengujian halaman pemanggilnya](assets/img/90-pengujian-halaman-pemanggilnya.png)

### Mengirim data dengan POST

**Perbarui api/artikel.php**

![Perbarui api/artikel.php](assets/img/91-perbarui-api-artikel-php.png)

**Tambahkan method baru di class database**

![Tambahkan method baru di class database](assets/img/92-tambahkan-method-baru-di-class-database.png)

### Mengirim form dengan fetch

**Perbarui api-demo.php**

![Perbarui api-demo.php](assets/img/93-perbarui-api-demo-php.png)

**Perbarui artikel-api.js**

![Perbarui artikel-api.js](assets/img/94-perbarui-artikel-api-js.png)

### Pengujian form post

**Ketika belum login**

![Ketika belum login](assets/img/95-ketika-belum-login.png)

**Ketika sudah login**

![Ketika sudah login](assets/img/96-ketika-sudah-login.png)

## Pengayaan put/patch dan delete

**Tambahkan kedua function ini di class database**

![Tambahkan kedua function ini di class database](assets/img/97-tambahkan-function-update-dan-delete-di-class-database.png)

**Tambahkan blok put/patch dan delete di api/artikel.php**

![Tambahkan blok put/patch dan delete di api/artikel.php](assets/img/98-tambahkan-blok-put-patch-dan-delete-di-api-artikel-php.png)

**Perbarui api-demo.php**

![Perbarui api-demo.php](assets/img/99-perbarui-api-demo-php.png)

**Perbarui artikel-api.js**

![Perbarui artikel-api.js](assets/img/100-perbarui-artikel-api-js.png)

![Perbarui artikel-api.js (lanjutan)](assets/img/101-lanjutan-artikel-api-js.png)

## Pengujian API

**Get endpoint artikel**

![Get endpoint artikel](assets/img/102-get-endpoint-artikel.png)

**Get saat table kosong**

![Get saat table kosong](assets/img/103-get-saat-table-kosong.png)

**Post tanpa judul**

![Post tanpa judul](assets/img/104-post-tanpa-judul.png)

**Post tanpa login**

![Post tanpa login](assets/img/95-ketika-belum-login.png)

**Post valid setelah login**

![Post valid setelah login](assets/img/96-ketika-sudah-login.png)

**Method tidak didukung**

![Method tidak didukung](assets/img/105-method-tidak-didukung.png)

**Database tidak tersedia**

![Database tidak tersedia](assets/img/106-database-tidak-tersedia.png)

**Fetch gagal jaringan**

![Fetch gagal jaringan](assets/img/107-fetch-gagal-jaringan.png)

**Data berisi karakter html**

![Data berisi karakter html](assets/img/108-data-berisi-karakter-html.png)

## Pertanyaan Pemahaman

1. Apa perbedaan API dan REST API? API adalah antarmuka komunikasi antarperangkat lunak secara umum, sedangkan REST API adalah gaya perancangan API berbasis web yang memanfaatkan standar protokol HTTP (method, URL resource, dan kode status) serta umumnya bertukar data dalam format JSON.

2. Apa fungsi endpoint? Endpoint berfungsi sebagai alamat URL spesifik pada server (misalnya /api/artikel) yang menjadi titik masuk bagi client untuk mengirim request dan menerima response atas suatu resource.

3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE. GET digunakan untuk membaca atau mengambil data, POST untuk menambahkan data baru, PUT untuk mengganti seluruh isi resource yang ada, PATCH untuk memperbarui sebagian data, dan DELETE untuk menghapus data.

4. Mengapa API sering menggunakan JSON? JSON memiliki ukuran teks yang ringan, mudah dibaca manusia, didukung secara bawaan oleh JavaScript di browser, serta mudah diolah oleh hampir semua bahasa backend seperti json_encode() dan json_decode() di PHP.

5. Apa perbedaan request body JSON dengan form-urlencoded? form-urlencoded mengirim data sebagai pasangan key=value yang dipisahkan karakter & (langsung terbaca di $_POST PHP), sedangkan JSON mengirim teks objek atau array terstruktur yang di PHP harus dibaca lewat php://input lalu di-decode.

6. Mengapa response.ok perlu diperiksa sebelum memproses Fetch? Karena fetch() hanya melempar error saat jaringan terputus dan tidak otomatis gagal pada status HTTP 400, 401, 404, atau 500, sehingga response.ok (status 200–299) perlu dicek untuk menangani respons gagal dari server.

7. Apa fungsi JSON.stringify() dan response.json()? JSON.stringify() mengubah objek JavaScript menjadi string JSON untuk dikirim pada body request, sedangkan response.json() membaca dan mem-parsing respons JSON dari server kembali menjadi objek JavaScript.

8. Mengapa POST harus divalidasi di server? Validasi di frontend (HTML/JavaScript) hanya membantu kenyamanan pengguna dan mudah dilewati lewat DevTools atau Postman, sehingga server wajib memvalidasi ulang demi keamanan dan integritas data.

9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF? Karena browser otomatis menyertakan session cookie pada setiap request ke domain tujuan—termasuk jika dipicu secara diam-diam oleh situs berbahaya saat pengguna masih login—sehingga perlu perlindungan agar sesi tidak disalahgunakan.

10. Apa perbedaan status 401, 403, 404, dan 500? Status 401 Unauthorized berarti pengguna belum terautentikasi (belum login), 403 Forbidden berarti sudah login tetapi tidak memiliki hak akses, 404 Not Found berarti endpoint atau data tidak ditemukan, dan 500 Internal Server Error menandakan kegagalan tak terduga di sisi server.