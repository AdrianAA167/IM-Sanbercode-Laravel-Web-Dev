# Panduan Menjalankan Tugas 12 - Laravel

## 1. Buat Project Laravel
Jalankan di terminal (di folder repository tugas kamu):

```bash
composer create-project laravel/laravel:^13 inventoryapp_nama
cd inventoryapp_nama
```

Ganti `nama` dengan nama kamu, contoh: `inventoryapp_rezky`.

## 2. Salin File dari Paket Ini
Salin file-file berikut ke dalam project Laravel yang baru dibuat, **timpa (overwrite)** file yang sudah ada jika perlu:

- `routes/web.php` -> ke `inventoryapp_nama/routes/web.php`
- `app/Http/Controllers/DashboardController.php` -> ke `inventoryapp_nama/app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/FormController.php` -> ke `inventoryapp_nama/app/Http/Controllers/FormController.php`
- `resources/views/pages/home.blade.php` -> ke `inventoryapp_nama/resources/views/pages/home.blade.php`
- `resources/views/pages/register.blade.php` -> ke `inventoryapp_nama/resources/views/pages/register.blade.php`
- `resources/views/pages/welcome.blade.php` -> ke `inventoryapp_nama/resources/views/pages/welcome.blade.php`

Kalau folder `pages` belum ada di `resources/views`, buat dulu foldernya.

## 3. Jalankan Server Laravel

```bash
php artisan serve
```

Buka browser ke `http://127.0.0.1:8000` untuk melihat halaman Home.

## 4. Alur Aplikasi

1. **Home** (`/`) — halaman awal, ada tombol/link menuju halaman Register.
2. **Register** (`/register`) — form isi nama depan, nama belakang, jenis kelamin, kewarganegaraan, bahasa, dan bio. Saat disubmit, form mengirim POST request ke `/welcome`.
3. **Welcome** (`/welcome`) — menampilkan data yang tadi diisi di form Register (nama depan & nama belakang, dst).

## 5. Commit & Kumpulkan Tugas

```bash
git add .
git commit -m "Tugas 12 - Laravel Home Register Welcome"
git push
```

Lalu salin link commit terakhir dari halaman repository (GitLab/GitHub) dan submit ke Sanbercode sesuai instruksi tugas.

## Catatan Tambahan

- Pastikan menggunakan repository tugas yang sudah ada, jangan buat repository baru — cukup buat folder baru `inventoryapp_nama` di dalamnya.
- Jika ada error "Class not found" untuk controller, jalankan `composer dump-autoload`.
- Jika ada error terkait CSRF token saat submit form, pastikan tag `@csrf` ada di dalam form (sudah disertakan di file `register.blade.php`).
