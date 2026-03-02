Movie App – Laravel + OMDb API

    Movie App adalah aplikasi berbasis Laravel yang memungkinkan pengguna untuk :

Mencari film menggunakan OMDb API
Menampilkan film secara acak
Infinite Scroll (AJAX pagination)
Lazy Loading gambar
Menambahkan film ke Favorite
Menghapus film dari Favorite

    Aplikasi ini dibuat sebagai technical test untuk menunjukkan pemahaman :

Laravel MVC Architecture
REST API Integration
AJAX & Infinite Scroll
Frontend + Backend Integration
Database handling

🚀 Features
1. Movie Search
Pencarian film menggunakan OMDb API
Validasi minimal 3 karakter
Error handling jika film tidak ditemukan

2. Random Movies
Jika tidak melakukan pencarian, aplikasi menampilkan film secara acak

3. Infinite Scroll
Data dimuat otomatis saat scroll ke bawah
Menggunakan AJAX request
Tanpa reload halaman

4. Lazy Loading
Poster film menggunakan native lazy loading
Optimasi performa loading

5. Favorite System
Menambahkan film ke daftar favorit
Menampilkan daftar favorit
Menghapus dari favorit

🛠 Tech Stack

Laravel
PHP
MySQL
Guzzle HTTP Client
Bootstrap
JavaScript (AJAX)
OMDb API


🗂 Project Structure

Controller → Mengatur logic aplikasi
Service (OMDbService) → Mengelola komunikasi API
Blade Views → Tampilan frontend
AJAX → Infinite Scroll implementation

👨‍💻 Author
Rizky Ilman Nugraha