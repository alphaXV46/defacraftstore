# AI Environment Guide - DefaCraftStore (Laragon Windows)

Dokumen ini berisi informasi lingkungan pengembangan (environment) proyek DefaCraftStore di Laragon Windows untuk membantu AI / developer assistant lain memahami path executable dan aturan build yang digunakan agar tidak terjadi trial-and-error.

## Informasi Lingkungan (Environment Info)

- **OS**: Windows (dengan Laragon)
- **Lokasi Proyek**: `c:\laragon\www\DefaCraftStore`
- **Versi Laravel**: 13.x (membutuhkan PHP >= 8.4)
- **Path PHP**: `C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe`
- **Path Composer**: `C:\laragon\bin\composer\composer.phar`
- **Path NodeJS & NPM**: `C:\laragon\bin\nodejs\node-v22`

---

## Cara Menjalankan Perintah Terminal (How to Run Commands)

Karena executables di atas tidak berada di PATH global sistem operasi Windows, Anda **harus** menambahkan path tersebut ke environment PATH saat menjalankan command line di PowerShell:

### 1. Menjalankan Perintah PHP / Artisan
Jalankan artisan menggunakan interpreter PHP 8.4:
```powershell
C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe artisan <command>
```
Atau modifikasi PATH di awal baris:
```powershell
$env:PATH = "C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64;" + $env:PATH; php artisan <command>
```

### 2. Menjalankan Composer
```powershell
C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe C:\laragon\bin\composer\composer.phar <composer-command>
```

### 3. Menjalankan NPM / Vite Build (PENTING)
NPM memanggil perintah `node` secara internal saat menjalankan script seperti `npm run dev` atau `npm run build`. Oleh karena itu, path Node harus dimasukkan ke `$env:PATH` sebelum memanggil npm:
```powershell
$env:PATH = "C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64;C:\laragon\bin\nodejs\node-v22;" + $env:PATH; & "C:\laragon\bin\nodejs\node-v22\npm.cmd" run build
```

---

## Catatan Tambahan (Notes)
- **Jangan gunakan PHP 8.3**: Proyek ini memiliki dependensi yang membutuhkan minimal PHP 8.4. Menjalankan artisan/composer dengan PHP 8.3 akan gagal karena kegagalan *platform check* Composer.
- **Pemuatan Alpine.js**: Livewire 3 memuat Alpine.js secara otomatis. Jangan mengimpor/menginisialisasi ulang Alpine di `resources/js/app.js` secara manual kecuali dikonfigurasi secara khusus agar tidak terjadi inisialisasi ganda.
