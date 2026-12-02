# Tugas Besar Modul C: Tiket & Kategori (Laravel)

**Nama:** Shiva Reyhana · **NIM:** 102022500341
**Studi Kasus 08:** Sistem Pengelolaan Event dan Workshop
**Modul:** C. Klasifikasi kategori tiket beserta benefit

## Fitur
- **CRUD tiket**: tambah, lihat daftar, detail, edit, hapus (event, nama tiket, tipe Early Bird/Regular/VIP, harga, kuota, benefit checkbox).
- **Validasi**: semua field wajib, harga ≥ 0, kuota ≥ 1, dan total kuota tiket satu event tidak boleh melebihi kapasitas event (Modul A).
- **Autentikasi** (Laravel Breeze) + middleware **CekLogin**: halaman tiket hanya bisa dibuka setelah login.
- **Role** dengan middleware **CekRole**:
  | | Admin | Peserta |
  |---|---|---|
  | Lihat daftar & detail tiket | ✔ | ✔ |
  | Tambah / Edit / Hapus | ✔ | ✘ (403) |
  | Beli tiket (kuota berkurang 1) | ✘ | ✔ |
- **Menu bersama** (`menu-modul.blade.php`) untuk berpindah antar modul Event, Pembicara, Tiket, Peserta.

## Struktur file (pola MVC)
| File | Isi |
|---|---|
| `database/migrations/..._create_tikets_table.php` | Tabel `tikets` (id, event, nama, tipe, harga, kuota, benefit) |
| `database/migrations/..._add_role_to_users_table.php` | Kolom `role` (admin/peserta) di tabel `users` |
| `database/seeders/UserRoleSeeder.php` | Akun contoh admin dan peserta |
| `app/Models/Tiket.php` | **Model** Eloquent tabel `tikets` |
| `app/Http/Controllers/TiketController.php` | **Controller**: index, create, store, show, edit, update, destroy, beli |
| `app/Http/Middleware/CekLogin.php`, `CekRole.php` | Middleware login dan role |
| `bootstrap/app.php` | Pendaftaran alias middleware `ceklogin` dan `role` |
| `routes/tiket.php` | Route resource tiket + route beli |
| `resources/views/tiket/index, form, show.blade.php` | **View**: tabel, form tambah/edit, detail |
| `resources/views/menu-modul.blade.php` | Menu navigasi bersama |
| `public/css/style.css` | Tampilan (warna marun #8b1a2b) |

## Cara menjalankan (di project Laravel 11/12 + Breeze)
1. Salin folder-folder di atas ke project Laravel dengan path yang sama.
2. Tambahkan `'role'` ke `$fillable` di `app/Models/User.php`.
3. Tambahkan di akhir `routes/web.php`:
   ```php
   require __DIR__.'/tiket.php';
   ```
4. Atur database di `.env` (MySQL, database `wad_event_workshop`), lalu:
   ```
   php artisan migrate
   php artisan db:seed --class=UserRoleSeeder
   php artisan serve
   ```
5. Buka http://127.0.0.1:8000/tiket

**Akun contoh:** `admin@tiket.test` / `password` dan `peserta@tiket.test` / `password`
