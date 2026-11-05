# amigo-backend

Lapisan backend AMIGO — Kelompok 4, Rekayasa Sistem Informasi.

## Teknologi
- PHP 8 + Laravel (pola MVC)
- MySQL 8 (skema ada di repo `amigo-data`)

## Struktur
- `app/Http/Controllers` — 11 controller
- `app/Models` — 12 model (satu per tabel)
- `app/Services` — OtpService, PaymentGatewayClient

## Cara menjalankan
1. Jalankan `schema/amigo_schema.sql` dari repo `amigo-data`.
2. Salin `.env.example` menjadi `.env`, lalu isi `DB_DATABASE=amigo`.
3. Jalankan `composer install` lalu `php artisan serve`.

Catatan: jangan jalankan `php artisan migrate` pada database amigo, karena tabel sudah dibuat lewat DDL.
