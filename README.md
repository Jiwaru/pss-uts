# Laravel CRUD Multi-Container dengan Docker Compose

## Arsitektur Aplikasi

Aplikasi ini terdiri dari 2 service:

-   **web-laravel**: Laravel 12 (PHP 8.2 + Apache) di port **8001**
-   **db-laravel**: MySQL 8.0 di port **3307** (host docker, mapped ke 3306 di dalam container)
-   **Volume**: `dbdata` untuk persistent storage data MySQL

```
┌─────────────┐          Docker Network         ┌─────────────┐
│ web-laravel│◄──────────────────────────────►│db-laravel  │
│ (Laravel)  │                               │(MySQL)     │
└─────────────┘                               └─────────────┘
      │───────── data persist (volume: dbdata) ─────────│
```

## Fitur

-   CRUD Produk (Create, Read, Update, Delete)
-   CRUD User (Create, Read, Update, Delete)
-   Database MySQL dengan persistent volume

---

## Langkah Menjalankan

### 1. Prasyarat

-   Docker Desktop terinstall dan berjalan
-   Port **8001** (web) dan **3307** (MySQL) tidak digunakan aplikasi lain

### 2. Salin/clone Folder Project Laravel CRUD

Tempatkan file `Dockerfile`, `docker-compose.yml`, dan `.env` di root project.

### 3. Edit File `.env` Laravel

Pastikan konfigurasi database seperti berikut:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel
DB_PASSWORD=passlaravel
```

### 4. Build \& Jalankan Semua Container

```bash
docker-compose up -d
```

Output yang diharapkan:

```
[+] Running 2/2
 ✔ Container db-laravel   Running
 ✔ Container web-laravel  Running
```

### 5. Jalankan Migrasi Database

```bash
docker-compose exec web php artisan migrate
```

### 6. (Opsional) Jalankan Seeder Dummy Data

```bash
docker-compose exec web php artisan db:seed --class=ProdukSeeder
docker-compose exec web php artisan db:seed --class=UserSeeder
```

### 7. Akses Aplikasi di Browser

Buka URL:

```
http://localhost:8001
```

### 8. Stop Semua Container Setelah Selesai

```bash
docker-compose down
```

Data database tetap aman di volume Docker `dbdata`.

---

**Catatan:**

-   Semua code \& konfigurasi sudah disesuaikan agar service web-laravel dapat langsung terhubung ke db-laravel tanpa setting manual.
-   Data MySQL tidak hilang meskipun container dimatikan, selama volume Docker aktif.
-   Untuk kolom produk foto: bisa dihapus melalui migrasi, model, dan view seperti penjelasan sebelumnya.

Aplikasi sekarang siap digunakan, dijalankan, dan didemokan dengan lingkungan yang seragam, stabil, dan mudah di maintenance.

<span style="display:none">[^1][^2][^3][^4][^5][^6][^7][^8]</span>

<div align="center">⁂</div>

[^1]: https://www.digitalocean.com/community/tutorials/how-to-install-and-set-up-laravel-with-docker-compose-on-ubuntu-20-04-id
[^2]: https://id.linkedin.com/pulse/docker-compose-laravel-postgresql-react-vite-muhamad-rafli-nur-ikhsan
[^3]: https://www.petanikode.com/laravel-11/
[^4]: https://www.youtube.com/watch?v=hgQgFjlCb_A
[^5]: https://dev.to/francescoxx/php-crud-rest-api-with-docker-2c3f
[^6]: https://course-net.com/blog/tutorial-crud-laravel-10/
[^7]: https://qadrlabs.com/post/tutorial-dockerize-aplikasi-laravel-12-memahami-containerisasi-untuk-development-environment
[^8]: https://www.malasngoding.com/tutorial-membuat-crud-dengan-laravel/
