Student Management System

Aplikasi manajemen data siswa berbasis web yang dibangun menggunakan Laravel, PHP, dan SQLite. Dirancang untuk mempermudah pengelolaan informasi siswa melalui antarmuka modern dengan pendekatan Glassmorphism dan responsive design.

Preview

Student Management System menyediakan dashboard untuk mengelola data siswa dengan tampilan yang bersih, minimalis, dan adaptif terhadap berbagai ukuran layar.

Design System

Element| Value
Midnight| "#111827"
Teal| "#14B8A6"
Cloud| "#F1F5F9"
UI Style| Glassmorphism
Layout| Responsive

Features

- Dashboard — Halaman utama pengelolaan data siswa.
- Create Student — Menambahkan data siswa baru.
- Read Student — Melihat daftar dan detail siswa.
- Update Student — Memperbarui informasi siswa.
- Delete Student — Menghapus data siswa.
- Search — Mencari siswa berdasarkan nama atau nomor induk.
- Pagination — Membagi daftar siswa menjadi beberapa halaman.
- Form Validation — Memvalidasi input sebelum disimpan.
- Responsive UI — Mendukung tampilan desktop dan mobile.
- Floating Navigation — Navigasi bawah pada perangkat mobile.

Tech Stack

- PHP
- Laravel
- SQLite
- Blade Template Engine
- HTML5
- CSS3
- Composer

Database Structure

Tabel utama: "siswas"

Column| Type
id| BIGINT
nomor_induk| VARCHAR
nama_lengkap| VARCHAR
jenis_kelamin| VARCHAR
tempat_lahir| VARCHAR
tanggal_lahir| DATE
alamat| TEXT
nomor_telepon| VARCHAR
email| VARCHAR
created_at| TIMESTAMP
updated_at| TIMESTAMP

Installation

1. Clone Repository

git clone <repository-url>
cd manajemen-siswa

2. Install Dependencies

composer install

3. Environment Configuration

cp .env.example .env

Generate application key:

php artisan key:generate

4. Configure SQLite

Create the database file:

touch database/database.sqlite

Edit ".env":

DB_CONNECTION=sqlite

5. Run Migration

php artisan migrate

6. Start Development Server

php artisan serve

Open your browser:

http://127.0.0.1:8000

Project Structure

manajemen-siswa/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── SiswaController.php
│   │
│   └── Models/
│       └── Siswa.php
│
├── database/
│   ├── migrations/
│   └── database.sqlite
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       │
│       └── siswa/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           ├── show.blade.php
│           └── form.blade.php
│
├── routes/
│   └── web.php
│
└── README.md

Available Routes

Method| Endpoint| Description
GET| "/"| Redirect to dashboard
GET| "/siswa"| Student list
GET| "/siswa/create"| Create form
POST| "/siswa"| Store student
GET| "/siswa/{siswa}"| Student details
GET| "/siswa/{siswa}/edit"| Edit form
PUT/PATCH| "/siswa/{siswa}"| Update student
DELETE| "/siswa/{siswa}"| Delete student

Running on Termux

This project can be developed and executed directly on Android using Termux.

Required packages:

pkg install php composer git

Run the application:

cd ~/manajemen-siswa
php artisan serve --host=0.0.0.0

Access locally through:

http://127.0.0.1:8000

Learning Objectives

This project demonstrates the practical implementation of Laravel development concepts:

- MVC Architecture
- Routing and Resource Controllers
- Blade Templates
- Database Migrations
- Eloquent ORM
- CRUD Operations
- Request Validation
- CSRF Protection
- Search Queries
- Pagination

Project Status

Development Stage: Ongoing

Built as a learning project for Laravel Development, Grade XI Software Engineering (RPL).

---

Built with Laravel. Developed on Android using Termux.
