# Go Qur'an Web Portal & Management System

Go Qur'an adalah platform portal publik dan sistem manajemen konten (CMS) keislaman yang modern, aman, dan berestetika tinggi. Platform ini dirancang untuk memudahkan penulisan dan penyebaran artikel wawasan keislaman serta panduan ibadah harian langkah-demi-langkah (seperti sholat, wudhu, dll.) yang dilengkapi dengan media visual maupun audio tuntunan.

---

## 🚀 Fitur Utama

### 1. Portal Publik (Landing Page Portal)
*   **Hero Banner Premium**: Desain modern dengan warna gradien *eye-catching* dan latar belakang dekoratif.
*   **Live Search Interaktif**: Pencarian dinamis menggunakan JavaScript untuk menyaring panduan dan artikel secara langsung tanpa memuat ulang halaman.
*   **Pembaca Publik**: Halaman detail publik yang bersih untuk artikel dan panduan ibadah harian lengkap dengan navigasi alur langkah.

### 2. Manajemen Panduan Ibadah (Guides)
*   **Langkah Dinamis**: Pengaturan langkah per langkah yang dinamis.
*   **Drag & Drop Ordering**: Pengurutan langkah yang intuitif menggunakan **SortableJS**.
*   **Siklus Warna Langkah (Dynamic Accent Color)**: Halaman form dan detail menampilkan warna aksen visual langkah yang berubah-ubah secara bergantian (Indigo, Emerald, Amber, Rose, Cyan) untuk mempermudah navigasi visual.
*   **Multimedia Per Langkah**: Setiap langkah dapat dilengkapi dengan Gambar Peraga, Video Peraga, maupun Audio/Suara tuntunan bacaan (didukung oleh Spatie Media Library).
*   **Teks Arab dengan Font Amiri**: Terintegrasi langsung dengan font Google **Amiri** untuk menyajikan tulisan aksara Arab secara orisinal dan indah.
*   **Draft Auto-Save Mode**: Penyimpanan draf tidak akan mengalihkan pengguna keluar dari form penyuntingan demi alur kerja yang mulus.

### 3. Manajemen Artikel & Kategori
*   **Editor Teks Kaya (WYSIWYG)**: Menggunakan **Summernote Lite** yang aman, bebas lisensi komersial, dan kaya fitur format teks mirip Microsoft Word.
*   **Sistem Otorisasi Multi-Role**: Pembagian hak akses antara `admin`, `penulis`, dan `user` menggunakan **Spatie Permission**.
*   **Alur Kerja Persetujuan**: Penulis dapat mengajukan draf, sedangkan Administrator berhak menyetujui (*Approve*) atau menolak (*Reject*) artikel sebelum diterbitkan ke publik.

### 4. Manajemen Pengguna (User Management)
*   **Implementasi Repository & Service Pattern**: Kode yang rapi dengan pemisahan mutlak logika bisnis dari Controller.
*   **Sinkronisasi Peran**: Pengaturan role Spatie secara langsung saat pembuatan/pembaruan user.
*   **Proteksi Lockout**: Aturan keamanan ketat yang melarang admin menghapus akunnya sendiri secara tidak sengaja.
*   **Yajra DataTables**: Penyajian tabel daftar pengguna yang cepat dengan fitur pencarian, filter, dan pagination AJAX.

### 5. Keamanan & Audit
*   **Audit Log Keamanan**: Pencatatan riwayat aktivitas Eloquent secara otomatis untuk aksi *create*, *update*, dan *delete* demi transparansi data.

---

## 🛠️ Tech Stack & Dependensi

*   **Framework Utama**: Laravel 11.x (PHP 8.2+)
*   **Database**: SQLite (atau MySQL)
*   **Penyimpanan Media**: Spatie Media Library (mendukung Local Storage dan Cloudflare R2)
*   **Keamanan & Akses**: Spatie Permission
*   **UI/UX**: Vanilla CSS (Tailored HSL & Outfit Font), jQuery, Yajra DataTables, SortableJS, Summernote Lite, SweetAlert2, Bootstrap Icons.

---

## 🔧 Panduan Instalasi & Menjalankan Project

Ikuti langkah-langkah di bawah ini untuk memasang project di komputer lokal Anda:

1.  **Clone Repositori**:
    ```bash
    git clone https://github.com/AbdulR26/go_quran_web.git
    cd go_quran_web
    ```

2.  **Install Dependensi Composer**:
    ```bash
    composer install
    ```

3.  **Salin Konfigurasi Environment**:
    ```bash
    cp .env.example .env
    ```

4.  **Generate Application Key**:
    ```bash
    php artisan key:generate
    ```

5.  **Konfigurasi Database**:
    Secara default, Laravel menggunakan SQLite. Buat database kosong terlebih dahulu:
    ```bash
    touch database/database.sqlite
    ```

6.  **Jalankan Migrasi & Seeding Data Awal**:
    Ini akan membuat skema tabel dan mengisi data administrator default:
    ```bash
    php artisan migrate --seed
    ```
    *   *Akun Admin Default*: `admin@goquran.com` / `password123`

7.  **Hubungkan Storage**:
    ```bash
    php artisan storage:link
    ```

8.  **Jalankan Local Development Server**:
    ```bash
    php artisan serve
    ```
    Buka `http://127.0.0.1:8000` pada peramban/browser Anda.

---

## 🧪 Menjalankan Automated Tests

Aplikasi ini dilengkapi dengan pengujian unit dan fitur untuk memastikan integritas logika bisnis (terutama pada modul Manajemen Pengguna):
```bash
php artisan test
```
