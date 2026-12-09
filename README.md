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

### Pertanyaan Pemahaman

1. Perbedaan autentikasi dan otorisasiAutentikasi adalah proses memverifikasi identitas pengguna, misalnya dengan mencocokkan email dan password saat login. Otorisasi adalah proses menentukan hak akses pengguna setelah identitasnya terverifikasi, misalnya memastikan hanya pengguna yang sudah login yang boleh membuka dashboard dan hanya pengguna ber-role admin yang boleh mengakses halaman admin/kelola.

2. Mengapa password tidak boleh disimpan sebagai teks biasa
Jika database bocor atau diakses pihak yang tidak berwenang, seluruh password asli pengguna akan langsung terbaca dan mudah disalahgunakan. Risikonya semakin besar karena banyak pengguna memakai password yang sama di berbagai layanan lain. Oleh karena itu, password wajib diubah menjadi representasi hash satu arah sebelum disimpan.

3. Perbedaan password_hash() dan password_verify()

password_hash() digunakan saat registrasi (atau saat mengubah password) untuk mengubah password teks biasa menjadi string hash satu arah yang dilengkapi salt acak sebelum disimpan ke database.

password_verify() digunakan saat login untuk mencocokkan password teks biasa yang diinput pengguna terhadap string password_hash yang tersimpan di database, lalu mengembalikan nilai true jika cocok atau false jika tidak.

4. Fungsi session_start() dan mengapa dipanggil sebelum outputsession_start() berfungsi memulai sesi baru atau melanjutkan sesi PHP yang sudah aktif serta mengirimkan header HTTP berisi cookie session ID ke browser. Fungsi ini harus dipanggil sebelum ada HTML, teks, atau spasi yang dikirimkan ke browser karena header HTTP wajib dikirim lebih dulu sebelum body respons; jika dipanggil setelah output, PHP akan memunculkan error Headers already sent.

5. Mengapa session_regenerate_id(true) dipanggil setelah login
Pemanggilan session_regenerate_id(true) mengganti session ID lama dengan session ID baru yang acak sekaligus menghapus data sesi lama di server. Langkah ini mencegah serangan Session Fixation, yaitu kondisi ketika penyerang memanfaatkan session ID sebelum login untuk membajak sesi pengguna setelah berhasil masuk.

6. Data yang layak disimpan ke session
Data yang layak disimpan adalah informasi identitas minimum yang sering dibutuhkan selama sesi berlangsung, yaitu id, nama, email, dan role. Data sensitif seperti password asli maupun password_hash tidak boleh disimpan ke dalam $_SESSION.

7. Mengapa route dashboard harus diperiksa di sisi server
Pengguna dapat mengetik langsung URL /dashboard/index di address bar browser atau memanipulasi permintaan HTTP dari sisi klien. Pemeriksaan di sisi server (Auth::requireLogin()) menjamin bahwa siapa pun yang tidak memiliki sesi login valid tetap ditolak dan langsung diarahkan ke halaman login.

8. Perbedaan menyembunyikan menu dan membatasi akses routeMenyembunyikan menu (seperti pada template/sidebar.php) hanya mengatur tampilan antarmuka agar tautan tidak terlihat di layar, tetapi halaman tetap bisa diakses jika pengguna mengetahui URL-nya. Membatasi akses route di sisi server (pada router index.php dan class Auth) adalah kontrol keamanan yang sesungguhnya karena server memblokir akses langsung melalui redirect ke halaman login atau status 403 Forbidden.

9. Mengapa role tidak boleh dipilih bebas saat registrasi publik
Jika form registrasi menyediakan pilihan role secara bebas, siapa pun dapat mendaftar langsung sebagai admin dan mengambil alih hak akses administratif (privilege escalation). Pada registrasi publik, role harus ditetapkan otomatis di sisi server sebagai 'user', sedangkan penetapan role 'admin' hanya boleh dilakukan oleh pengelola sistem melalui database atau panel admin.

10. Alur login hingga dashboard ditampilkan

Browser mengirim email dan password melalui form POST ke route /auth/login.

Front controller (index.php) memanggil session_start(), memuat class yang dibutuhkan, lalu meneruskan request ke module/auth/login.php.

Server mencari akun berdasarkan email di database menggunakan prepared statement (findUserByEmail()).

Jika akun ditemukan, password_verify() memeriksa kecocokan password input terhadap password_hash di database.

Jika valid, server menjalankan session_regenerate_id(true), menyimpan id, nama, email, dan role ke $_SESSION["user"], lalu melakukan redirect ke /dashboard/index.

Browser meminta /dashboard/index, router memeriksa status login lewat Auth::requireLogin(), dan karena session aktif, module/dashboard/index.php merender halaman dashboard dengan data pengguna yang diamankan menggunakan htmlspecialchars().
