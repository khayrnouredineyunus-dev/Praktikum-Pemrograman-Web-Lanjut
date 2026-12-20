# Portfolio Khayr

Website portfolio pribadi untuk mata kuliah Praktikum Pemrograman Web Lanjut. Pengunjung bisa melihat daftar project, mencari dan memfilternya, lalu mengirim pesan lewat form kontak. Admin mengelola project, foto, post, kategori, dan pesan masuk.

- Nama: Khayr Nouredine Yunus
- Prodi: D-IV Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi UGM
- Dibuat dengan Laravel 13, MySQL, Blade, Tailwind CSS 3, Alpine.js, dan Vite

## Domain dan entitas

Domain yang dipilih adalah **portfolio pribadi**. Istilah di soal dipetakan seperti ini:

| Istilah umum | Di proyek ini | Tabel |
|---|---|---|
| Item | Project | `projects` |
| Kategori | Kategori | `categories` |
| Tag | Teknologi | `technologies` |
| Galeri | Foto project | `project_images` |
| Pesan | Pesan kontak | `contacts` |

Field khusus domain adalah `project_date` (tanggal project). Field ini diisi lewat form admin, tampil di halaman detail, dan bisa dipakai untuk mengurutkan daftar project.

## Fitur

Pengunjung:
- Daftar project berstatus published, 9 per halaman
- Pencarian, filter kategori dan teknologi, serta pengurutan yang bisa dipakai bersamaan
- Detail project dengan galeri foto dan project lain yang sekategori
- Form kontak dengan validasi, dibatasi 3 kiriman per menit
- REST API untuk project, kategori, dan teknologi

Admin:
- Dashboard berisi ringkasan data, project terbaru, status cache, dan antrean
- Tambah, ubah, dan hapus project beserta thumbnail dan galeri
- Ubah nama kategori
- Kelola post, termasuk trash dan restore
- Membaca pesan masuk

## Instalasi

Kebutuhan: PHP 8.3 ke atas, Composer, Node.js, dan MySQL.

```bash
git clone https://github.com/khayrnouredineyunus-dev/Praktikum-Pemrograman-Web-Lanjut.git
cd Praktikum-Pemrograman-Web-Lanjut

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Buat database MySQL bernama `portofolio`, lalu sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portofolio
DB_USERNAME=root
DB_PASSWORD=

CACHE_STORE=database
QUEUE_CONNECTION=database
```

Siapkan tabel, data contoh, dan link folder upload:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
```

Jalankan di dua terminal:

```bash
php artisan serve
php artisan queue:work
```

Buka `http://localhost:8000`. Worker dibutuhkan supaya notifikasi dari form kontak diproses.

### Akun contoh

| Peran | Email | Password |
|---|---|---|
| Admin | admin@example.com | password123 |
| User biasa | test@example.com | password |

Akun ini hanya untuk percobaan lokal. Data project dari seeder juga data contoh.

## Route penting

| Method | URL | Keterangan | Akses |
|---|---|---|---|
| GET | `/` | Beranda | publik |
| GET | `/projects` | Daftar project, parameter `search`, `category`, `technology`, `sort`, `page` | publik |
| GET | `/projects/{slug}` | Detail project | publik |
| GET | `/about`, `/education` | Profil dan pendidikan | publik |
| GET, POST | `/contact` | Form kontak | publik |
| GET | `/login` | Masuk | tamu |
| GET | `/dashboard` | Dashboard | login |
| GET, POST | `/projects/create`, `/projects` | Tambah project | login |
| GET, PUT, DELETE | `/projects/{id}/edit`, `/projects/{id}` | Ubah dan hapus project | admin |
| GET, PUT | `/admin/categories`, `/admin/categories/{id}` | Ubah nama kategori | admin |
| GET | `/admin/contacts` | Pesan masuk | admin |
| POST | `/admin/cache/clear` | Bersihkan cache portfolio | admin |
| GET | `/posts` | Kelola post | admin |

## REST API

Semua endpoint publik, hanya menampilkan project published, dan dibatasi **60 permintaan per menit** per IP. Kalau lewat batas, server membalas 429.

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/projects` | Daftar project, 9 per halaman. Parameter `search`, `category`, `page` |
| GET | `/api/projects/{slug}` | Detail satu project |
| GET | `/api/categories` | Daftar kategori dan jumlah project |
| GET | `/api/technologies` | Daftar teknologi |

Contoh:

```bash
curl "http://localhost:8000/api/projects?category=web&search=kasir"
```

## Cache

Data yang jarang berubah disimpan di cache (driver database):

| Key | Isi | Lama simpan |
|---|---|---|
| `portfolio.featured` | Project unggulan di Beranda | 30 menit |
| `portfolio.technologies` | Daftar teknologi | 1 jam |
| `portfolio.categories` | Daftar kategori untuk filter | 1 jam |
| `portfolio.category-counts` | Jumlah project per kategori | 1 jam |

Cache dihapus otomatis saat datanya berubah, lewat `ProjectController`, `CategoryObserver`, dan `TechnologyObserver`. Class yang boleh dibaca dari cache didaftarkan di `config/cache.php` pada opsi `serializable_classes`.

## Queue

Antrean memakai database (`QUEUE_CONNECTION=database`). Setiap pesan kontak mengirim job `SendContactNotification`, jadi pengunjung tidak perlu menunggu proses notifikasi. Job yang gagal bisa dilihat dan diulang:

```bash
php artisan queue:failed
php artisan queue:retry all
```

## Menjalankan test

```bash
npm run build
php artisan test
```

Test memakai SQLite di memori, jadi ekstensi `pdo_sqlite` harus aktif dan data di MySQL tidak terpengaruh.

## Catatan deployment

1. Atur `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` sesuai domain, dan kredensial database.
2. Pasang dependensi dan build aset:

   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force
   php artisan storage:link
   ```

3. Simpan konfigurasi ke cache:

   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

4. Jalankan `php artisan queue:work` lewat Supervisor atau systemd supaya hidup terus. Setelah update kode, jalankan `php artisan queue:restart`.
5. Arahkan web server ke folder `public`, dan jangan pakai akun contoh dari seeder.

## ERD

```mermaid
erDiagram
    categories ||--o{ projects : "punya"
    projects ||--o{ project_images : "punya"
    projects ||--o{ project_technology : ""
    technologies ||--o{ project_technology : ""

    users {
        bigint id PK
        string name
        string email UK
        string role
        timestamp email_verified_at
        string password
        string remember_token
        timestamps timestamps
    }
    categories {
        bigint id PK
        string name UK
        string slug UK
        timestamps timestamps
    }
    technologies {
        bigint id PK
        string name UK
        string slug UK
        timestamps timestamps
    }
    projects {
        bigint id PK
        string judul
        string slug UK
        bigint category_id FK
        string stack
        string short_description
        mediumtext deskripsi
        string status
        date project_date
        boolean is_featured
        string link
        string repository_url
        string thumbnail
        timestamps timestamps
    }
    project_technology {
        bigint project_id PK, FK
        bigint technology_id PK, FK
    }
    project_images {
        bigint id PK
        bigint project_id FK
        string path
        string caption
        int sort_order
        timestamps timestamps
    }
    posts {
        bigint id PK
        string title
        mediumtext description
        enum status
        timestamps timestamps
        timestamp deleted_at
    }
    contacts {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
        timestamps timestamps
    }
```

Tabel `users`, `posts`, dan `contacts` berdiri sendiri. Tabel bawaan Laravel seperti `sessions`, `cache`, dan `jobs` tidak digambar.

## Video demo

(link menyusul)
