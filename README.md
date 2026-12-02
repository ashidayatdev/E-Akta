# E-Akta

Layanan akta kelahiran digital (Laravel 12). Dijalankan dengan **Podman** — tidak perlu XAMPP, PHP, Composer, Node, maupun MySQL di komputer.

## Isi lingkungan

| Service      | Fungsi                                   | Alamat                  |
|--------------|------------------------------------------|-------------------------|
| `app`        | PHP 8.3 + Apache + Chromium (untuk arsip JPG) | http://localhost:8000 |
| `db`         | MariaDB 11.4 (pengganti MySQL XAMPP)     | `localhost:3307`        |
| `phpmyadmin` | Kelola database                          | http://localhost:8080   |
| `mailpit`    | Kotak masuk email lokal (OTP masuk ke sini) | http://localhost:8025 |
| `node`       | Vite dev server (Tailwind/JS)            | http://localhost:5173   |

## 1. Pasang Podman

**Windows**
```powershell
winget install RedHat.Podman
podman machine init
podman machine start
pip install podman-compose      # atau pasang Podman Desktop, compose sudah termasuk
```

**Linux (Ubuntu/Debian)**
```bash
sudo apt install podman podman-compose
```

Cek: `podman --version` dan `podman-compose --version` (atau `podman compose version`).

> Windows: untuk performa terbaik, simpan project di dalam WSL (mis. `\\wsl$\Ubuntu\home\kamu\e-akta`), bukan di `C:\`. Instalasi `vendor/` di drive Windows jauh lebih lambat.

## 2. Jalankan

```bash
cd e-akta
podman compose up -d --build        # atau: podman-compose up -d --build
podman compose logs -f app          # pantau proses setup
```

Pertama kali berjalan akan otomatis: membuat `.env`, `composer install`, `key:generate`, dan `migrate`. Tunggu sampai muncul `siap di http://localhost:8000` (beberapa menit). Service `node` juga menjalankan `npm install` sekali; CSS/JS baru tampil setelah selesai (`podman compose logs -f node`).

Buka http://localhost:8000.

## Perintah sehari-hari

```bash
podman compose up -d                 # nyalakan
podman compose down                  # matikan (data DB tetap aman di volume)
podman compose down -v               # matikan + HAPUS data DB

# Artisan: jalankan sebagai www-data agar file log/cache tidak jadi milik root
podman compose exec -u www-data app php artisan migrate
podman compose exec -u www-data app php artisan tinker

# Composer (sebagai root, bebas)
podman compose exec app composer require nama/paket
```

## Pindah data dari XAMPP

1. Di phpMyAdmin XAMPP: pilih database lama → **Export** → simpan `.sql`.
2. Buka http://localhost:8080 (login `root` / `root_secret`) → pilih database `e_akta` → **Import** → pilih file `.sql`.
3. Berkas upload (`storage/app/public/...`) ikut terbawa karena folder project dipakai langsung oleh container.

Jika sudah impor data lama, jangan jalankan `migrate:fresh` (akan menghapus semuanya).

## Kredensial default

| Item | Nilai |
|------|-------|
| Database | `e_akta` |
| User / password | `eakta` / `eakta_secret` |
| Root password | `root_secret` |

Ini hanya untuk pengembangan lokal. Ubah di `compose.yaml` **dan** `.env` bersamaan jika ingin mengganti (lalu `podman compose down -v` agar DB dibuat ulang).

## Troubleshooting

- **CSS/JS tidak muncul / error `Vite manifest`** → pastikan container `node` jalan: `podman compose logs node`.
- **`Permission denied` pada `storage/`** → `podman compose exec app chmod -R a+rwX storage bootstrap/cache`.
- **Port 8000/8080/3307 sudah terpakai** → ubah angka kiri di bagian `ports` pada `compose.yaml`.
- **Host Linux dengan SELinux** sudah ditangani lewat `security_opt: label=disable`.
- **Database belum siap saat pertama start** → `podman compose restart app` (migrasi dijalankan ulang).
- **Build produksi tanpa dev server**: `podman compose run --rm node sh -c "npm install && npm run build"` lalu hentikan service `node`.
