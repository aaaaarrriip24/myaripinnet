# Mikrotik Billing — Admin Web App

Aplikasi billing ISP / RT-RW-Net terintegrasi **Mikrotik RouterOS**, untuk admin internal.
Mengelola pelanggan **PPPoE & Hotspot**, tagihan, pembayaran (manual + gateway), isolir/aktivasi
otomatis di router, dan notifikasi WhatsApp/email. Semua transaksi diproses **server-side** dengan
buku besar (ledger) yang dapat diaudit.

## Arsitektur

```
My Assistant Web App/
├─ engine/   → Lumen 10  : BACKEND penuh (REST API JSON, DB, billing, Mikrotik, payment, notifikasi)   :8001
└─ admin/    → Laravel 11 : FRONTEND (Blade + Bootstrap 5), memanggil API engine via Guzzle           :8000
```

- Browser ⇄ **Laravel (admin)** ⇄ (Guzzle, server-side) ⇄ **Lumen (engine)** ⇄ MySQL + RouterOS.
- Token API disimpan di **session server-side** Laravel — tidak pernah dikirim ke browser.
- DB sepenuhnya milik engine (Lumen). Frontend tidak mengakses DB bisnis (session = file).
- Tanpa framework JS / SPA. Aset (Bootstrap, Chart.js) di-host lokal — tanpa build step.

## Kebutuhan

- **PHP 8.3** (di mesin ini: Laravel Herd → `C:\Users\MSI\.config\herd\bin\php83\php.exe`).
  Ekstensi: `pdo_mysql, sockets, openssl, mbstring, curl, gd, zip`.
- **MySQL / MariaDB** (di mesin ini: XAMPP → `C:\xampp\mysql`).
- **Composer 2.10+**.

> Catatan mesin ini: `php` di PATH menunjuk XAMPP PHP 8.1 (terlalu tua). **Selalu pakai path absolut
> Herd php83** untuk semua perintah artisan/composer. Composer dijalankan via
> `php83 C:\ProgramData\ComposerSetup\bin\composer.phar`.

## Instalasi (sudah dilakukan)

Dependency sudah terpasang dan DB `mikrotik_billing` sudah dibuat & di-migrate+seed. Jika perlu
mengulang dari awal:

```bash
PHP83="/c/Users/MSI/.config/herd/bin/php83/php.exe"
PHAR="/c/ProgramData/ComposerSetup/bin/composer.phar"

# Backend
cd engine && "$PHP83" "$PHAR" install
"$PHP83" artisan migrate:fresh --seed     # buat tabel + data awal

# Frontend
cd ../admin && "$PHP83" "$PHAR" install
```

Buat database (sekali): jalankan MySQL XAMPP lalu
`mysql -u root -e "CREATE DATABASE mikrotik_billing CHARACTER SET utf8mb4"`.

## Menjalankan

Nyalakan MySQL (XAMPP) lebih dulu, lalu 2 service:

```bash
PHP83="/c/Users/MSI/.config/herd/bin/php83/php.exe"

# 1) Backend engine (port 8001)
cd engine && "$PHP83" -S 127.0.0.1:8001 -t public

# 2) Frontend admin (port 8000)
cd admin && "$PHP83" artisan serve --port=8000
```

Buka **http://localhost:8000** → login:

| Email | Password | Role |
|---|---|---|
| `admin@billing.test` | `password` | admin |
| `operator@billing.test` | `password` | operator |

### Otomasi billing (penjadwalan)

Jalankan scheduler engine (idealnya via Task Scheduler / cron tiap menit):

```bash
cd engine && "$PHP83" artisan schedule:run     # menjalankan job harian sesuai jadwal
```

Atau jalankan command manual kapan saja:

```bash
"$PHP83" artisan billing:generate-invoices   # buat tagihan menjelang jatuh tempo (idempoten)
"$PHP83" artisan billing:mark-overdue        # tandai tagihan lewat jatuh tempo
"$PHP83" artisan billing:auto-isolir         # isolir penunggak (lewat masa tenggang) + putus di router
```

## Konfigurasi (via menu **Pengaturan** di panel)

- **Perusahaan**: nama, alamat, telepon, email (dipakai di notifikasi).
- **Billing**: pajak (%), H- generate tagihan, masa tenggang isolir.
- **Payment Gateway**: pilih Midtrans/Tripay, isi Server/Client Key Midtrans, mode produksi.
- **Notifikasi WhatsApp**: pilih Fonnte/Wablas, isi token.

Kredensial gateway/WA dibaca dari Pengaturan (fallback ke `.env` engine). Email memakai SMTP di
`.env` engine (`MAIL_*`; default `MAIL_MAILER=log` → email ditulis ke `engine/storage/logs`).

### Mikrotik

- `MIKROTIK_DRIVER=api` (default) → koneksi RouterOS asli. Tambah router di menu **Router**
  (host, port API 8728, user, password) lalu **Test Koneksi**.
- `MIKROTIK_DRIVER=fake` → driver tiruan untuk demo/dev tanpa router.
- Saat pelanggan dibuat/aktif/isolir, secret PPP / user Hotspot dibuat/di-enable/disable di router.
  Semua operasi tercatat di menu **Log → Mikrotik**.

### Webhook Pembayaran (Midtrans)

Set **Payment Notification URL** di dashboard Midtrans ke:

```
http://<host-publik-engine>/api/v1/webhooks/midtrans
```

Webhook diverifikasi signature (SHA-512) dan idempoten. Saat pembayaran settlement → tagihan lunas
→ pelanggan otomatis diaktifkan kembali di router + dikirim notifikasi.

## Struktur penting

- `engine/app/Services/BillingService.php` — otoritas tunggal mutasi uang (ledger, invoice, payment, batch).
- `engine/app/Mikrotik/` — driver RouterOS (`ApiDriver`, `FakeDriver`) + `MikrotikManager`.
- `engine/app/Payments/` — `PaymentGateway` (Midtrans/Tripay) + manager.
- `engine/app/Notifications/` — WhatsApp (Fonnte/Wablas) + `NotificationService`.
- `engine/app/Http/Controllers/` — REST resource controllers + `WebhookController`.
- `admin/app/Services/EngineApi.php` — klien Guzzle ke engine (menyisipkan token sesi).
- `admin/resources/views/` — Blade UI per modul.

## Keamanan

CSRF di form Laravel; auth bearer-token + cek role di engine; password router & PPPoE dienkripsi
(`APP_KEY`); webhook payment signature-verified; setiap mutasi uang di dalam `DB::transaction` dengan
nominal dihitung ulang server-side + ditulis ke tabel `transactions` (ledger).

## Catatan / pengembangan lanjut

- Tripay & Wablas masih stub — lengkapi `TripayGateway` / `WablasGateway` bila dipakai.
- Generator voucher Hotspot massal (cetak) belum termasuk (v2).
- Pembatasan UI per-role operator dapat diperketat (backend sudah membatasi tulis router/paket ke admin).
