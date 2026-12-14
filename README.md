# Satu Data Pontianak (Purwarupa)

Purwarupa pengembangan REST API dan antarmuka portal Satu Data Kota Pontianak menggunakan Laravel 12.
Dibuat dalam rangka Praktik Kerja Lapangan (PKL) di Dinas Komunikasi dan Informatika Kota Pontianak.

Proyek ini terdiri dari dua bagian dalam satu aplikasi Laravel:

- **Backend**: REST API yang menyediakan data tema, perangkat daerah (OPD), dan dataset.
- **Frontend**: antarmuka web (Blade + Bootstrap) yang mengambil data dari REST API tersebut.

## Teknologi

- Laravel 12 (PHP) dan SQLite
- Bootstrap 5 dan Bootstrap Icons (file lokal di `public/vendor`)
- Chart.js 4 (file lokal di `public/vendor/chartjs`)

## Cara menjalankan

```bash
git clone https://github.com/Byakkokaz/magang-satudata-pontianak.git
cd magang-satudata-pontianak
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

Jika file `database/database.sqlite` belum ada, `php artisan migrate` akan menawarkan untuk membuatnya.

Frontend memanggil API lewat HTTP, jadi jalankan **dua server** di dua terminal:

```bash
php artisan serve                # API, port 8000
php artisan serve --port=8001    # tampilan, port 8001
```

Buka tampilan di `http://127.0.0.1:8001`.

Alamat API diatur di `config/satudata.php` dan bisa diganti lewat `.env`:

```
SATUDATA_API_URL=http://127.0.0.1:8000/api/v1
```

Tampilan memakai Bootstrap dan Chart.js lokal, sehingga tidak perlu menjalankan `npm run dev`.

## Endpoint API

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/v1/themes` | Daftar tema beserta jumlah dataset |
| GET | `/api/v1/opds` | Daftar perangkat daerah beserta jumlah dataset |
| GET | `/api/v1/datasets` | Daftar dataset (dengan pagination) |
| GET | `/api/v1/datasets/{slug}` | Detail dataset beserta nilainya per wilayah dan tahun |
| GET | `/api/v1/datasets/{slug}/export/csv` | Unduh nilai dataset dalam format CSV |

Parameter untuk `/api/v1/datasets`:

| Parameter | Keterangan |
|---|---|
| `search` | Kata kunci pada judul atau deskripsi |
| `theme` | Slug tema |
| `opd` | Slug perangkat daerah |
| `year` | Tahun rilis |
| `page` | Nomor halaman |
| `per_page` | Jumlah data per halaman (1 sampai 100, bawaan 10) |

## Halaman antarmuka

| Alamat | Halaman |
|---|---|
| `/` | Beranda: pencarian, ringkasan, tema, dan daftar dataset |
| `/dataset` | Daftar dataset dengan pencarian, filter tema dan OPD, serta pagination |
| `/dataset/{slug}` | Detail dataset: informasi, grafik, tabel, dan unduh CSV |
| `/perangkat-daerah` | Daftar perangkat daerah |
| `/visualisasi` | Grafik batang, garis, atau donat dari dataset yang dipilih |

## Struktur yang perlu diketahui

```
app/Http/Controllers/Api/V1/   controller REST API (backend)
app/Http/Controllers/          controller halaman web (frontend)
app/Services/SatuDataApi.php   pengambil data dari REST API untuk frontend
config/satudata.php            alamat REST API
resources/views/               tampilan Blade
public/css, public/js          gaya dan skrip tampilan
```

## Pembagian tugas

- Backend (REST API): Fajar Saputra
- Frontend (antarmuka): Muhammad Farraz Akbar
