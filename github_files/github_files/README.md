# 🏢 Office Smart — Sistem Peminjaman Ruang Rapat

Aplikasi manajemen peminjaman ruang rapat berbasis **PHP Native + MySQL**, dijalankan dengan **Docker**.

![Build Status](https://github.com/USERNAME/sm_fixed/actions/workflows/docker.yml/badge.svg)

---

## ⚡ Cara Cepat Jalankan

```bash
# 1. Clone repository
git clone https://github.com/USERNAME/sm_fixed.git
cd sm_fixed

# 2. Jalankan Docker
docker-compose up -d --build

# 3. Buka browser
# http://localhost:8080
```

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | PHP 8.2 Native |
| Database | MySQL 8.0 |
| Web Server | Apache (via Docker) |
| Container | Docker + Docker Compose |

---

## 🗄️ Koneksi Database (DBeaver / MySQL Client)

| Field | Nilai |
|---|---|
| Host | `localhost` |
| Port | `3307` |
| Database | `db_office_smart` |
| Username | `root` |
| Password | `root` |

---

## 📁 Struktur Folder

```
sm_fixed/
├── .github/workflows/   ← GitHub Actions CI/CD
├── .devcontainer/       ← VS Code Dev Container
├── assets/              ← CSS & JS
├── config/              ← Koneksi database
├── database/            ← SQL init schema & data
├── includes/            ← Header & Footer
├── modules/
│   ├── booking/         ← Peminjaman ruangan
│   ├── karyawan/        ← Data karyawan
│   └── ruangan/         ← Data ruangan
├── docker-compose.yml
├── Dockerfile
└── INSTALL.md           ← Panduan instalasi lengkap
```

---

## 🌐 Halaman Aplikasi

| Halaman | URL |
|---|---|
| Dashboard Booking | http://localhost:8080 |
| Data Karyawan | http://localhost:8080/modules/karyawan/index.php |
| Data Ruangan | http://localhost:8080/modules/ruangan/index.php |
| Log Aktivitas | http://localhost:8080/logs.php |
