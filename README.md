# 1. Sistem Informasi Manajemen Booking Studio Musik

Aplikasi web berbasis **Laravel** yang dirancang untuk mengelola operasional penyewaan ruangan studio musik serta penyewaan peralatan musik tambahan secara terstruktur. Proyek ini disusun sebagai Tugas Besar mata kuliah **Pemrograman Berorientasi Objek (PBO)** dengan menerapkan arsitektur MVC (*Model-View-Controller*), relasi database Eloquent ORM (*One-to-Many* dan *Many-to-Many* melalui tabel pivot `booking_equipment`), validasi input, dan autentikasi pengguna.

---

## 2. Identitas Mahasiswa
* **Nama:** INDAH ZAHROTUL AINI
* **NPM:** 2025606601031
* **Kelas:** B (SEMESTER 3)
* **Mata Kuliah:** Pemrograman Berorientasi Objek (PBO)
* **Repositori GitHub:** `indah031/pbo-laravel-01-studiomusik`

---

## 3. Teknologi yang Digunakan
* **Bahasa Pemrograman:** PHP 8.2+
* **Framework Backend:** Laravel 11 / 12
* **Database:** MySQL (XAMPP)
* **Frontend & Styling:** Blade Templating Engine, HTML5, CSS3, Bootstrap 5
* **Web Server Lokal:** Apache / PHP Artisan Built-in Server

---

## 4. Daftar Fitur Aplikasi
1. **Autentikasi Pengguna (`Auth`):** Sistem login admin (`admin@studiomusik.com`) yang melindungi seluruh halaman pengelolaan data menggunakan `middleware(['auth'])`.
2. **Manajemen Data Ruangan Studio (CRUD):** Mengelola daftar ruangan studio musik (`Studio`), kapasitas, tarif sewa per jam, dan status ruangan.
3. **Manajemen Data Peralatan Musik (CRUD):** Mengelola inventaris alat musik tambahan (`Equipment`) seperti gitar, drum, mikrofon, dan amplifier yang dapat disewa bersamaan dengan studio.
4. **Transaksi Booking & Sewa Alat Musik (CRUD + Relasi Many-to-Many):** Mencatat pemesanan jadwal ruangan studio (`Booking`) sekaligus memilih lebih dari satu peralatan musik tambahan dalam satu transaksi menggunakan tabel pivot `booking_equipment` (`attach()` dan `sync()`).

---

## 5. Pemetaan Implementasi 14 Materi PBO

| No | Materi PBO | Implementasi pada Proyek Studio Musik | Nama Class / Interface | Letak File |
| :--- | :--- | :--- | :--- | :--- |
| 1 | **Class & Object** | Definisi class model entitas dan controller yang diinstansiasi saat permintaan HTTP berjalan | `Studio`, `Equipment`, `Booking`, `User`, `BookingController` | `app/Models/Studio.php`, `app/Models/Booking.php`, `app/Http/Controllers/BookingController.php` |
| 2 | **Property & Method** | Atribut data model dan fungsi aksi CRUD serta relasi antar entitas | `Booking` (`$fillable`, `studio()`, `equipments()`), `BookingController` (`index()`, `store()`, `update()`) | `app/Models/Booking.php`, `app/Http/Controllers/BookingController.php` |
| 3 | **Constructor (`__construct`)** | Inisialisasi otomatis saat objek controller atau framework dijalankan | `Controller`, `BookingController` | `app/Http/Controllers/Controller.php`, `app/Http/Controllers/BookingController.php` |
| 4 | **Encapsulation (Access Modifier)** | Pembatasan hak akses properti dan method menggunakan `public`, `protected`, dan `private` | `Booking` (`protected $fillable`), `User` (`protected $fillable`, `protected $hidden`) | `app/Models/Booking.php`, `app/Models/User.php` |
| 5 | **Inheritance (Pewarisan)** | Model `Studio`, `Equipment`, `Booking` mewarisi `Model` Eloquent; `User` mewarisi `Authenticatable`; Controller mewarisi `Controller` | `Studio`, `Equipment`, `Booking`, `User`, `BookingController` | `app/Models/Studio.php`, `app/Models/Booking.php`, `app/Models/User.php` |
| 6 | **Polymorphism (Overriding)** | Penyesuaian definisi relasi dan perilaku method bawaan Eloquent ORM pada masing-masing model | `Studio` (`bookings()`), `Equipment` (`bookings()`), `Booking` (`studio()`, `equipments()`) | `app/Models/Studio.php`, `app/Models/Equipment.php`, `app/Models/Booking.php` |
| 7 | **Abstraction** | Penyembunyian kompleksitas query SQL melalui abstraksi Eloquent ORM | `Model` (Eloquent), `BookingController` | `app/Http/Controllers/BookingController.php` |
| 8 | **Interface** | Penerapan kontrak autentikasi bawaan Laravel pada class pengguna | `Authenticatable` (`Illuminate\Foundation\Auth\User`) | `app/Models/User.php` |
| 9 | **Static Method & Property** | Pemanggilan method statis untuk query database, pembuatan data, dan pendaftaran rute | `Booking::with()`, `Booking::create()`, `Route::resource()`, `Route::middleware()` | `app/Http/Controllers/BookingController.php`, `routes/web.php` |
| 10 | **Namespace & Autoloading** | Pengorganisasian struktur kelas berbasis standar PSR-4 agar terhindar dari konflik penamaan | `App\Models`, `App\Http\Controllers` | `app/Models/*.php`, `app/Http/Controllers/*.php` |
| 11 | **Relasi Antar Objek (Association)** | Relasi *One-to-Many* (`Studio` memiliki banyak `Booking`) dan *Many-to-Many* (`Booking` memiliki banyak `Equipment` via tabel pivot `booking_equipment`) | `Studio`, `Equipment`, `Booking` | `app/Models/Studio.php`, `app/Models/Equipment.php`, `app/Models/Booking.php` |
| 12 | **Exception Handling & Validation** | Penanganan validasi input form secara otomatis sebelum data disimpan ke database | `BookingController` (`$request->validate([...])`) | `app/Http/Controllers/BookingController.php` |
| 13 | **Collection & Array Manipulation** | Pengolahan kumpulan objek hasil query Eloquent dan sinkronisasi data tabel pivot | `BookingController` (`latest()->get()`, `attach()`, `sync()`) | `app/Http/Controllers/BookingController.php` |
| 14 | **Arsitektur MVC & Dependency Injection** | Pemisahan lapisan data (`Model`), tampilan (`View`), dan logika (`Controller`) serta injeksi objek `Request` | `BookingController`, Blade Views | `app/Http/Controllers/BookingController.php`, `resources/views/` |

---

## 6. Panduan Instalasi & Konfigurasi Database dari Awal

1. **Clone Repositori:**
   ```bash
   git clone [https://github.com/indah031/pbo-laravel-01-studiomusik.git](https://github.com/indah031/pbo-laravel-01-studiomusik.git)
   cd pbo-laravel-01-studiomusik

```

2. **Instal Dependensi Composer:**
   ```bash
   composer install
   ```

3. **Konfigurasi File Environment (`.env`):**
   Salin file `.env.example` menjadi `.env`, lalu sesuaikan pengaturan database MySQL berikut:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_studiomusik
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Buat Database & Jalankan Migrasi:**
   Buat database baru bernama `db_studiomusik` di **phpMyAdmin**, lalu jalankan perintah berikut di terminal:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

5. **Jalankan Server Aplikasi:**
   ```bash
   php artisan serve
   ```
   Buka aplikasi di browser melalui alamat `[http://127.0.0.1:8000](http://127.0.0.1:8000)` dan masuk menggunakan akun default:
   * **Email:** `admin@studiomusik.com`
   * **Password:** `12345678`

---

## 7. Screenshot Tampilan Aplikasi

<img width="959" height="539" alt="Screenshot 2026-12-13 100030" src="https://github.com/user-attachments/assets/cd0c6ee7-1edb-4898-8719-fb522e7ddd01" />
<img width="959" height="539" alt="Screenshot 2026-12-13 100053" src="https://github.com/user-attachments/assets/fcc4dfe6-dd88-465d-8ece-4adff52a1a95" />
<img width="959" height="539" alt="Screenshot 2026-12-13 100143" src="https://github.com/user-attachments/assets/46210de9-4943-4f7f-9ca1-8ba36d7875c2" />
<img width="959" height="539" alt="Screenshot 2026-12-13 100204" src="https://github.com/user-attachments/assets/729311b2-8d63-46d1-b39c-0c9610be069e" />
<img width="959" height="539" alt="Screenshot 2026-12-13 100221" src="https://github.com/user-attachments/assets/f3e60b29-23e4-466d-ae63-e09cc7b96a7a" />
<img width="959" height="539" alt="Screenshot 2026-12-13 100250" src="https://github.com/user-attachments/assets/ad925816-a331-41c0-82a5-31192f3a45ee" />
<img width="959" height="539" alt="Screenshot 2026-12-13 100342" src="https://github.com/user-attachments/assets/955fb4e4-dc53-4ac9-8c44-4d95adaab17c" />






---

## 8. Tautan (Link) Video YouTube Demonstrasi
* **Link Video YouTube:** *(Tempelkan link YouTube video presentasimu di sini)*















