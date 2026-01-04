## Pantai Modangan Website

Project ini adalah website resmi untuk destinasi wisata **Pantai Modangan**, dibangun dengan menggunakan **Laravel 12**, Blade, dan asset statis (CSS & JS) yang sudah dioptimasi dari versi HTML statis sebelumnya.

Website ini terdiri dari dua bagian utama:
- **Halaman publik**: landing page informasi pantai, galeri foto, sejarah, dan informasi tiket.
- **Halaman admin**: panel sederhana untuk mengelola konten (galeri, artikel sejarah, paket tenda, dan pengaturan situs).

## Fitur Utama

- Manajemen admin (login, logout, status aktif, last login).
- Kelola konten sejarah (sejarah pantai) melalui halaman admin.
- Kelola galeri foto (upload, hapus) ke folder `public/uploads/galeri`.
- Kelola paket tenda dan informasi harga.
- Kelola informasi karcis dan maps footer.
- Routing backward-compatible untuk file HTML lama (misal: `sejarah.html`, `galeri.html`).

## Requirement

- PHP ^8.2
- Composer
- Node.js & NPM
- SQLite (default) atau database lain yang kompatibel dengan Laravel

## Instalasi

1. Clone repository:
	```bash
	git clone https://github.com/USERNAME/pantai-modangan.git
	cd pantai-modangan
	```

2. Install dependency PHP:
	```bash
	composer install
	```

3. Salin file environment dan generate key:
	```bash
	cp .env.example .env
	php artisan key:generate
	```

4. Jalankan migrasi dan seeder (akan membuat admin default dan data awal yang diperlukan):
	```bash
	php artisan migrate --seed
	```

5. Install dan build asset frontend:
	```bash
	npm install
	npm run build
	```

## Menjalankan Aplikasi

Untuk mode development:

```bash
php artisan serve
```

Jika ingin menjalankan Vite dev server sekaligus:

```bash
npm run dev
```

Setelah server berjalan, akses:

- Halaman publik: `http://localhost:8000/`
- Halaman admin: `http://localhost:8000/admin/login`

## Environment & Konfigurasi

- Aplikasi secara default menggunakan **SQLite** (lihat `config/database.php` dan `.env.example`).
- Guard auth diarahkan ke model `Admin` (lihat `config/auth.php`).
- Pastikan file `.env` **tidak di-commit** (sudah di-ignore di `.gitignore`).

## Deployment Singkat

1. Pastikan environment produksi memiliki PHP, Composer, Node.
2. Copy source code ke server.
3. Jalankan perintah:
	```bash
	composer install --no-dev --optimize-autoloader
	php artisan config:cache
	php artisan route:cache
	npm install
	npm run build
	```
4. Atur web server (Apache/Nginx) agar root mengarah ke folder `public/`.

## Lisensi

Proyek ini menggunakan kerangka kerja Laravel yang berlisensi MIT. Konten dan aset Pantai Modangan sepenuhnya milik pemilik/resmi pengelola Pantai Modangan.

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
