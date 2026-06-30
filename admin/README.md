# admin/ — Frontend (Laravel 11)

Panel admin (Blade + Bootstrap 5) untuk **Mikrotik Billing**. Ini hanya **frontend**: seluruh data
dan logika ada di backend Lumen (`../engine`). Browser hanya berbicara ke app ini; app ini memanggil
REST API engine via Guzzle (server-side) dengan token yang disimpan di session.

> Dokumentasi lengkap (arsitektur, setup, menjalankan, konfigurasi) ada di **[../README.md](../README.md)**.

## Jalankan

```bash
PHP83="/c/Users/MSI/.config/herd/bin/php83/php.exe"
"$PHP83" artisan serve --port=8000        # http://localhost:8000
```

Backend engine harus berjalan di `http://127.0.0.1:8001` (lihat `ENGINE_URL` di `.env`).

Login default: `admin@billing.test` / `password`.

## Yang ada di sini

- `app/Services/EngineApi.php` — klien Guzzle ke engine (menyisipkan bearer token dari session).
- `app/Http/Controllers/` — controller tipis yang meneruskan ke API engine & merender Blade.
- `app/Http/Middleware/AuthSession.php` — proteksi halaman berdasarkan token di session.
- `resources/views/` — UI per modul (pelanggan, paket, router, tagihan, pembayaran, log, pengaturan).
- `public/vendor/` — Bootstrap, Bootstrap Icons, Chart.js (lokal, tanpa build).

Tidak ada database bisnis di sini (session & cache memakai filesystem).
