# Restaurant Microservices

Project Tugas Besar Microservices menggunakan Laravel.

## Anggota                                           
* Bonar Halomoan Simanjuntak // 1101223400
* Taufiqul Hafizh // 1101223383
* Aline Angelina // 1101223265


## Teknologi
* Laravel 12
* PHP 8.2
* MySQL
* Docker
* REST API

# Arsitektur

Project terdiri dari 3 service.

| Service         | Port |
| --------------- | ---- |
| Gateway         | 8000 |
| Auth Service    | 8001 |
| Project Service | 8002 |

---

# Fitur

* Login
* Logout
* CRUD Menu
* Upload Gambar Menu
* CRUD Resep
* Search Menu
* Filter Kategori

---

# Struktur Folder

```
restaurant-microservices/

│── docker-compose.yml

│

├── gateway/

├── auth-service/

├── project-service/
```

---

# Cara Menjalankan
Clone repository

```
git clone <repository>
Masuk folder projec
cd restaurant-microservices
Install dependency
composer install
Copy file environment
cp .env.example .env
Generate key
php artisan key:generate
Migrasi database
php artisan migrate
Jalankan service
php artisan serve
Atau menggunakan Docker
docker compose up --build

```
---

# API

## Authentication
* Login
* Logout

## Menu
* GET /api/menus
* POST /api/menus
* PUT /api/menus/{id}
* DELETE /api/menus/{id}

## Recipe

* GET /api/recipes
* POST /api/recipes
* PUT /api/recipes/{id}
* DELETE /api/recipes/{id}

# Database
Menggunakan MySQL.

# Docker
Setiap service memiliki Dockerfile masing-masing.
Docker Compose digunakan untuk menjalankan seluruh service secara bersamaan.

# Author
Kelompok 12 (Bonar,Hafizh,Aline)