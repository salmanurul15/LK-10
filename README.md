# LK-10 & LK-11: Pengelolaan Data Mahasiswa (Laravel)

Proyek ini adalah aplikasi pengelolaan data mahasiswa berbasis web yang dikembangkan menggunakan **Laravel**, **Bootstrap 5**, dan **WorkOS AuthKit** untuk sistem autentikasi single sign-on (SSO). 

Sebagai bagian dari tugas **LK-11**, proyek ini telah dianalisis, diperbaiki dari beberapa bug minor, serta dilakukan refactoring kode agar lebih bersih (*clean code*), modular, dan efisien.

---

## Identitas Mahasiswa
* **Nama:** Salma Nurul Aliyah  
* **NIM:** 24102036  
* **Mata Kuliah:** Pemrograman Web  

---

## Ringkasan Perubahan (LK-11)

Laporan lengkap mengenai perubahan ini dapat dilihat pada file [LK-11.md](file:///d:/D/laragon/www/LK-10/LK-11.md). Berikut adalah ringkasannya:

### 1. Perbaikan Bug Minor (Bug Fix Log)
* **Perbaikan Tampilan Pagination (UI Bug):** Menyetel paginator Laravel agar menggunakan tema Bootstrap 5 (`Paginator::useBootstrapFive()`) menggantikan tema Tailwind CSS default yang merusak tampilan visual halaman daftar mahasiswa.
* **Perbaikan Tag Bahasa HTML (Localization Bug):** Mengubah atribut HTML `lang="en"` menjadi `lang="id"` pada layout utama agar konsisten dengan seluruh konten aplikasi yang menggunakan Bahasa Indonesia.
* **Keamanan Form Frontend (UX / DB Safety Bug):** Menambahkan atribut `maxlength` pada input text NIM (20 karakter), Nama Lengkap (100 karakter), Email (100 karakter), dan Jurusan (100 karakter) di form tambah dan edit mahasiswa untuk mencegah input berlebih sebelum dikirim ke server.
* **Logika Batasan Angkatan (Logical Bug):** Melonggarkan batas atas validasi angkatan mahasiswa dari tahun saat ini (`date('Y')`) menjadi tahun saat ini + 1 (`date('Y') + 1`) untuk memfasilitasi administrasi angkatan masa depan.

### 2. Refactoring Kode (Refactoring Log)
* **Route Model Binding:** Menyederhanakan method `edit`, `update`, dan `destroy` di `MahasiswaController` dengan memanfaatkan fitur Route Model Binding Laravel (`Mahasiswa $mahasiswa`) untuk menggantikan query manual `findOrFail($id)`.
* **DRY Login Routes:** Menghapus duplikasi logika rute login (closure di `web.php` untuk rute `/`, `/auth/login`, dan `/login-page`) dan mengonsolidasikannya ke dalam satu method `showLoginForm()` di `AuthController`.
* **Sentralisasi Aturan Validasi:** Memindahkan definisi aturan validasi input mahasiswa dari masing-masing controller web dan API ke dalam satu method statis `rules($id)` di model `Mahasiswa` untuk menghindari redudansi kode.

---

## Cara Menjalankan Proyek

### 1. Prasyarat
* PHP >= 8.2
* Composer
* Node.js & NPM
* Server Database (MySQL / MariaDB)

### 2. Instalasi
Clone repositori ini, lalu masuk ke direktori proyek dan jalankan perintah:
```bash
# Instal dependensi PHP
composer install

# Instal dependensi Frontend
npm install

# Buat file konfigurasi .env
copy .env.example .env
```

### 3. Konfigurasi Database & WorkOS
Atur koneksi database dan kredensial WorkOS Anda di file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=

WORKOS_CLIENT_ID=client_xxx
WORKOS_API_KEY=key_xxx
WORKOS_REDIRECT_URI=http://localhost:8000/auth/callback
```

Jalankan migrasi database:
```bash
php artisan migrate
```

### 4. Menjalankan Server Aplikasi
Jalankan server lokal Laravel dan build frontend:
```bash
# Jalankan server Laravel
php artisan serve

# Jalankan Vite server (opsional untuk asset bundling)
npm run dev
```

### 5. Menjalankan Pengujian (Tests)
Untuk memastikan seluruh komponen berjalan normal dan tidak ada fungsi yang rusak setelah perbaikan, jalankan pengujian unit/fitur:
```bash
php artisan test
```
