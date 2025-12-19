# Aplikasi Manajemen Toko

## Deskripsi
Aplikasi manajemen inventory sederhana (produk, kategori, supplier, customer, dan pesanan) dengan SPA Vue di atas backend API Laravel.

## Tech Stack
- Backend: Laravel 12 (REST API, Sanctum)
- Frontend: Vue 3 + Vite (Bootstrap UI)
- Database: MySQL

## Fitur
- Autentikasi login (token) dengan proteksi route
- CRUD Produk, Kategori, Supplier, Customer
- Pesanan: tambah item, ubah status, hapus
- Filtering, sorting, pagination dasar di dashboard

## Cara Menjalankan (Local Dev)
1. git clone https://github.com/your/repo.git
2. cd kepl-uts && cp .env.example .env lalu sesuaikan DB
3. composer install && php artisan key:generate
4. npm install
5. php artisan migrate
6. Jalankan backend: php artisan serve
7. Jalankan frontend: npm run dev
