# Aplikasi Toko (toko_adit)

Aplikasi pengelolaan data produk berbasis Laravel 12 & Bootstrap 5 dengan fitur CRUD Produk serta autentikasi Register & Login.

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database MySQL pada `.env` (contoh: `DB_CONNECTION=mysql`, `DB_DATABASE=db_toko`, `DB_USERNAME=root`, `DB_PASSWORD=`), buat database `db_toko`, lalu jalankan:

```bash
php artisan migrate
php artisan serve
```
