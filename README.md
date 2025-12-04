# Project Initialization Guide
## 🚀 Requirements

Sebelum memulai, pastikan sudah terpasang:

* **Docker**
* **Docker Compose**
* **Git**
* **PHP 8.x** (opsional jika ingin menjalankan artisan manual)

---

## 📦 Installation

Clone repository:

```bash
git clone <repo-url>
cd <nama-project>
```

Copy file environment:

```bash
cp .env.example .env
```

---

## 🐳 Docker Setup

Jalankan perintah berikut untuk membangun container:

```bash
docker compose build
```

Lalu jalankan seluruh service:

```bash
docker compose up -d
```

---

## ⚙️ Konfigurasi Environment

Edit file `.env` sesuai kebutuhan:

```
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=root
```

**Catatan:**
Nama host database harus mengikuti service name pada `docker-compose.yml` (biasanya `db`).

---

## 🗄️ Migrasi & Seeder

Jalankan migrasi via Docker container:

```bash
docker compose exec app php artisan migrate --seed
```

---

## ▶️ Menjalankan Aplikasi

Setelah Docker berjalan:

* Backend API dapat diakses melalui:

```
http://localhost:8000
```

---

## 🧪 Postman API Documentation

Project ini menyediakan file dokumentasi Postman bernama **`api-test.postman_collection.json`**.

### 📥 Cara Import Dokumentasi API ke Postman

1. Buka aplikasi **Postman**.
2. Klik menu **Import** (biasanya di kiri atas).
3. Pilih tab **File**.
4. Klik **Upload Files**.
5. Arahkan ke folder project dan pilih file:

```
api-test.postman_collection.json
```

6. Klik **Import**.

Setelah import berhasil, Anda akan melihat folder collection berisi semua endpoint API yang sudah siap diuji.

---

## 🧪 Testing API (Postman)

Karena tidak ada auth / login, cukup panggil endpoint secara langsung:

```
GET http://localhost:8000/api/<endpoint>
```

Jika masih terjadi **404**, kemungkinan besar:

* Route belum dibuat atau salah prefix
* Project berjalan di port berbeda
* Container belum sepenuhnya up

---

## 📸 API Result Screenshots

Anda dapat menambahkan hasil screenshot sukses dari setiap endpoint API.

### 📁 Lokasi Penyimpanan Screenshot

```markdown
![Contoh Response post create](docs/screenshots/post-todo-create-success.png)
![Contoh Response export excel](docs/screenshots/get-export-excel-success.png)
![Contoh Response chart status](docs/screenshots/get-chart-status-success.png)
![Contoh Response chart priority](docs/screenshots/get-chart-priority-success.png)
![Contoh Response chart status](docs/screenshots/get-chart-assignee-success.png)
```
