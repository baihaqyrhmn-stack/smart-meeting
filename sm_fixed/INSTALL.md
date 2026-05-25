# 🚀 INSTALL GUIDE — Office Smart (sm_fixed)

Panduan lengkap untuk menjalankan project ini menggunakan **Docker**, **VS Code**, dan **DBeaver**.

---

## 📋 Prasyarat

Pastikan sudah terinstall di komputer Anda:

| Software | Versi Minimum | Download |
|---|---|---|
| Docker Desktop | 4.x | https://www.docker.com/products/docker-desktop |
| VS Code | 1.80+ | https://code.visualstudio.com |
| DBeaver Community | 23.x | https://dbeaver.io/download |
| Git | Opsional | https://git-scm.com |

---

## 🐳 1. MENJALANKAN DENGAN DOCKER

### Langkah 1 — Pastikan Docker Desktop berjalan
Buka **Docker Desktop**, tunggu hingga status **Running** (icon hijau di taskbar).

### Langkah 2 — Buka Terminal / Command Prompt
Masuk ke folder project:
```bash
cd path/ke/folder/sm_fixed
```

### Langkah 3 — Build & Jalankan Container
```bash
docker-compose up -d --build
```

Perintah ini akan:
- Build image PHP 8.2 + Apache dari `Dockerfile`
- Menjalankan container **sm_php** (web server) di port `8080`
- Menjalankan container **sm_mysql** (database) di port `3307`
- Otomatis mengimpor `database/init.sql` ke MySQL

### Langkah 4 — Cek Status Container
```bash
docker-compose ps
```
Pastikan kedua container statusnya `Up`:
```
NAME         STATUS
sm_php       Up
sm_mysql     Up
```

### Langkah 5 — Buka Aplikasi
Buka browser dan akses:
```
http://localhost:8080
```

---

## ✅ Perintah Docker Berguna

| Perintah | Fungsi |
|---|---|
| `docker-compose up -d` | Jalankan container (background) |
| `docker-compose down` | Hentikan & hapus container |
| `docker-compose restart` | Restart semua container |
| `docker-compose logs -f php` | Lihat log web server |
| `docker-compose logs -f mysql` | Lihat log database |
| `docker-compose down -v` | Hapus container + data MySQL (reset total) |

---

## 💻 2. KONEKSI KE VS CODE

### Cara A — Buka Folder Biasa (Tanpa Dev Container)
1. Buka VS Code
2. **File > Open Folder** → pilih folder `sm_fixed`
3. Install ekstensi yang direkomendasikan (akan muncul popup otomatis)
4. Jalankan Docker terpisah dari terminal

### Cara B — Dev Container (Direkomendasikan)
Edit langsung di dalam container agar environment sama persis.

**Langkah:**
1. Install ekstensi **Dev Containers** di VS Code:
   - Buka VS Code → `Ctrl+Shift+X`
   - Cari: `ms-vscode-remote.remote-containers`
   - Install

2. Pastikan Docker Desktop sudah berjalan

3. Buka folder `sm_fixed` di VS Code

4. Tekan `Ctrl+Shift+P` → ketik:
   ```
   Dev Containers: Reopen in Container
   ```

5. VS Code akan otomatis:
   - Menjalankan `docker-compose up`
   - Menyambungkan terminal ke dalam container `sm_php`
   - Menginstall ekstensi PHP, MySQL client, dll

6. Aplikasi bisa diakses di `http://localhost:8080`

### Ekstensi VS Code yang Terinstall Otomatis
| Ekstensi | Fungsi |
|---|---|
| `Intelephense` | Autocomplete & IntelliSense PHP |
| `MySQL Client` | Query database langsung di VS Code |
| `Auto Close Tag` | Tutup tag HTML otomatis |
| `Error Lens` | Tampilkan error inline |
| `Prettier` | Format kode otomatis |

---

## 🗄️ 3. KONEKSI KE DBEAVER

### Informasi Koneksi
| Field | Nilai |
|---|---|
| **Host** | `localhost` |
| **Port** | `3307` |
| **Database** | `db_office_smart` |
| **Username** | `root` |
| **Password** | `root` |
| **Driver** | MySQL 8 |

### Langkah Koneksi Manual
1. Buka **DBeaver**
2. Klik ikon **New Connection** (plug + icon) atau `Ctrl+Shift+N`  
3. Pilih **MySQL** → klik **Next**
4. Isi form koneksi:
   - Server Host: `localhost`
   - Port: `3307`
   - Database: `db_office_smart`
   - Username: `root`
   - Password: `root`
5. Klik **Test Connection** → pastikan muncul ✅ **Connected**
6. Klik **Finish**

### Setting Tambahan (Jika Koneksi Gagal)
Di tab **Driver Properties**, tambahkan:
```
allowPublicKeyRetrieval = true
useSSL                  = false
serverTimezone          = Asia/Jakarta
```

### Import via File XML
Alternatif cepat menggunakan file `dbeaver-connection.xml`:
1. DBeaver → **File > Import**
2. Pilih **DBeaver > Project**
3. Browse ke file `dbeaver-connection.xml` di folder project
4. Klik **Finish**

---

## 🗂️ Struktur Database

```
db_office_smart
├── m_ruangan       ← Master data ruang rapat
├── m_karyawan      ← Master data karyawan
├── t_booking       ← Transaksi peminjaman ruangan
└── t_log_aktivitas ← Log semua aktivitas
```

---

## ⚠️ Troubleshooting

### ❌ Port 8080 sudah dipakai
Edit `docker-compose.yml`, ganti port:
```yaml
ports:
  - "8888:80"   # ganti 8080 jadi 8888 (atau bebas)
```
Lalu akses di `http://localhost:8888`

### ❌ Port 3307 sudah dipakai
Edit `docker-compose.yml`:
```yaml
ports:
  - "3308:3306"   # ganti 3307 jadi 3308
```
Dan update koneksi DBeaver ke port `3308`

### ❌ Database kosong / tabel tidak ada
Reset data MySQL:
```bash
docker-compose down -v
docker-compose up -d --build
```
Ini akan menjalankan ulang `init.sql` dari awal.

### ❌ Container sm_php tidak mau start
Cek log error:
```bash
docker-compose logs php
```

### ❌ DBeaver tidak bisa konek
- Pastikan container `sm_mysql` sudah `Up`: `docker-compose ps`
- Pastikan port `3307` tidak diblokir firewall
- Tambahkan `allowPublicKeyRetrieval=true` di Driver Properties

---

## 📁 Struktur File Project

```
sm_fixed/
├── .devcontainer/
│   └── devcontainer.json     ← Konfigurasi VS Code Dev Container
├── .vscode/
│   ├── settings.json         ← Settings VS Code
│   └── extensions.json       ← Rekomendasi ekstensi
├── assets/
│   ├── css/style.css
│   └── js/script.js
├── config/
│   └── database.php          ← Konfigurasi koneksi MySQL
├── database/
│   └── init.sql              ← Script inisialisasi database
├── includes/
│   ├── header.php
│   └── footer.php
├── modules/
│   ├── booking/              ← CRUD peminjaman ruangan
│   ├── karyawan/             ← CRUD data karyawan
│   └── ruangan/              ← CRUD data ruangan
├── dbeaver-connection.xml    ← Import koneksi DBeaver
├── docker-compose.yml        ← Konfigurasi Docker
├── Dockerfile                ← Build image PHP+Apache
├── index.php                 ← Entry point (redirect ke booking)
└── logs.php                  ← Halaman log aktivitas
```

---

## 🌐 URL Aplikasi

| Halaman | URL |
|---|---|
| Dashboard Booking | http://localhost:8080 |
| Data Karyawan | http://localhost:8080/modules/karyawan/index.php |
| Data Ruangan | http://localhost:8080/modules/ruangan/index.php |
| Log Aktivitas | http://localhost:8080/logs.php |

---

*Project: Office Smart — Sistem Peminjaman Ruang Rapat*
