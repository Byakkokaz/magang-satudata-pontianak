# Backend REST API — Portal Satu Data Kota Pontianak

Backend layanan web RESTful API untuk **Portal Satu Data Kota Pontianak** yang dibangun menggunakan **Laravel 12** dan **Laravel Sanctum**. Proyek ini menyediakan katalog dataset statistik sektoral per tema dan Organisasi Perangkat Daerah (OPD), rincian data multi-tahun per kecamatan, ekspor CSV, serta endpoint autentikasi dan unggah dataset baru (baik melalui input JSON maupun impor file CSV).

---

## Prasyarat

- PHP `>= 8.2` (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer
- MySQL / MariaDB

---

## Panduan Instalasi & Menjalankan Proyek

1. **Instal dependensi PHP**
   ```bash
   composer install
   ```

2. **Salin berkas konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Sesuaikan variabel pada `.env`**
   Atur koneksi database MySQL, kredensial akun administrator seeder, serta origin CORS yang diizinkan:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_satudata_ptk
   DB_USERNAME=root
   DB_PASSWORD=

   ADMIN_EMAIL=admin@pontianak.go.id
   ADMIN_PASSWORD=isi_kata_sandi_aman

   CORS_ALLOWED_ORIGINS=http://localhost:5173,http://127.0.0.1:5173,http://localhost:3000
   ```

4. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```
   > **Catatan:** Data dataset yang dihasilkan oleh `CsvDatasetSeeder` bertanda `[Contoh]` merupakan data simulasi untuk keperluan pengembangan dan pengujian, bukan data resmi Pemerintah Kota Pontianak.

5. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   API akan tersedia di `http://127.0.0.1:8000/api/v1`.

---

## Menjalankan Pengujian Otomatis

Pengujian otomatis menggunakan PHPUnit dengan trait `RefreshDatabase`. Konfigurasi database pengujian diatur di `phpunit.xml` menggunakan koneksi MySQL terpisah (`db_satudata_ptk_test`) agar database utama tidak terhapus saat pengujian berjalan.

Pastikan database `db_satudata_ptk_test` sudah dibuat di MySQL, lalu jalankan:

```bash
php artisan test
```

---

## Daftar Endpoint API v1

Base URL: `/api/v1` (dilindungi rate limiter `api` sebanyak 60 permintaan/menit; endpoint login dilindungi rate limiter `login` sebanyak 5 percobaan/menit).

| Metode | Endpoint | Autentikasi | Keterangan |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/auth/login` | Publik | Autentikasi admin dan menghasilkan Bearer Token Sanctum |
| `POST` | `/api/v1/auth/logout` | Bearer Token | Mencabut token akses yang sedang digunakan |
| `GET` | `/api/v1/themes` | Publik | Daftar tema beserta jumlah dataset (`datasets_count`) |
| `GET` | `/api/v1/opds` | Publik | Daftar OPD beserta jumlah dataset (`datasets_count`) |
| `GET` | `/api/v1/datasets` | Publik | Daftar dataset dengan filter `search`, `theme`, `opd`, `year`, dan `per_page` |
| `GET` | `/api/v1/datasets/template/csv` | Publik | Unduh file template CSV (`template-dataset.csv`) |
| `GET` | `/api/v1/datasets/{slug}` | Publik | Detail dataset beserta rincian nilai statistik (`values`) |
| `GET` | `/api/v1/datasets/{slug}/export/csv` | Publik | Ekspor rincian nilai dataset ke format CSV (`{slug}.csv`) |
| `POST` | `/api/v1/datasets` | Bearer Token | Tambah dataset baru (input manual JSON atau unggah file CSV) |

---

## Contoh Payload Request

### 1. Login (`POST /api/v1/auth/login`)

**Headers:**
```http
Content-Type: application/json
Accept: application/json
```

**Body (JSON):**
```json
{
  "email": "admin@pontianak.go.id",
  "password": "isi_kata_sandi_aman"
}
```

Gunakan nilai `access_token` dari respons pada header `Authorization: Bearer <access_token>` untuk mengakses endpoint terproteksi.

---

### 2. Tambah Dataset — Mode Input Manual JSON (`POST /api/v1/datasets`)

**Headers:**
```http
Authorization: Bearer <access_token>
Content-Type: application/json
Accept: application/json
```

**Body (JSON):**
```json
{
  "theme_id": 1,
  "opd_id": 1,
  "title": "Jumlah Puskesmas Menurut Kecamatan",
  "description": "Rekapitulasi jumlah fasilitas kesehatan tingkat pertama di Kota Pontianak.",
  "unit": "Unit",
  "data_custodian": "Diskominfo Kota Pontianak",
  "update_frequency": "Tahunan",
  "coverage": "Kota Pontianak",
  "release_year": 2025,
  "values": [
    {
      "label": "Pontianak Kota",
      "year": 2025,
      "value": 7
    },
    {
      "label": "Pontianak Barat",
      "year": 2025,
      "value": 8
    }
  ]
}
```

---

### 3. Tambah Dataset — Mode Impor File CSV (`POST /api/v1/datasets`)

**Headers:**
```http
Authorization: Bearer <access_token>
Accept: application/json
```

**Body (`multipart/form-data`):**
- `theme_id`: `1`
- `opd_id`: `1`
- `title`: `Jumlah Puskesmas Menurut Kecamatan`
- `description`: `Rekapitulasi jumlah fasilitas kesehatan tingkat pertama.` *(opsional)*
- `unit`: `Unit`
- `release_year`: `2025`
- `file`: berkas `.csv` (maks. 2 MB) dengan format kolom `label,tahun,nilai`:

```csv
label,tahun,nilai
Pontianak Kota,2025,7
Pontianak Barat,2025,8
```
