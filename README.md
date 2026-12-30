# Pratest Admin — Sistem Manajemen Produk & Kategori Produk

Aplikasi admin panel berbasis **Laravel 13**, **PHP 8.3**, **MySQL**, **Blade**, dan **Bootstrap 5 (Sneat Admin Template)** yang mengadopsi tata letak, komponen Blade, konvensi model, serta pola query eksplisit (`select()`) dari project referensi **Bimonet**.

---

## Fitur Utama

- **Autentikasi Admin Panel**
  - Halaman login split-panel modern mengikuti layout auth Bimonet.
  - Mendukung login menggunakan **Username**, **Email**, atau **No. HP**.
  - Fitur *Ingat saya* (*Remember Me*) dan tombol tampil/sembunyikan password.
  - Pencatatan waktu login terakhir (`last_login_at`) dan proteksi session regeneration.
- **Dashboard Ringkasan**
  - Total nilai stok (*inventory value*), jumlah kategori & produk aktif, serta jumlah produk dengan stok menipis (≤ 10 unit).
  - Tabel ringkasan jumlah produk per kategori dan daftar 5 produk terbaru.
- **CRUD Relasi: Kategori Produk & Produk**
  - **Kategori Produk** (`product_category`): tambah, lihat (server-side DataTables + filter status), ubah, dan hapus (soft delete). Kategori yang masih memiliki produk aktif tidak dapat dihapus.
  - **Produk** (`product`): tambah, lihat (server-side DataTables + pencarian nama/SKU/kategori + filter kategori & status), ubah, dan hapus (soft delete).
  - Input harga menggunakan format nominal otomatis (`Inputmask` alias `nominal`).
  - Validasi server-side menggunakan `FormRequest` tanpa regex, dengan notifikasi error menggunakan SweetAlert2 (`setNotifInfo`).
- **Standar Arsitektur & Konvensi (Mengikuti Bimonet)**
  - **Template**: Sneat Bootstrap 5 dari `public/vendors/` & `public/css/` via `asset()`.
  - **Reusable Blade Components**: `app/View/Components/Form/*`, `app/View/Components/Section/*`, dan `resources/views/components/*` (mis. `<x-form.input-group>`, `<x-form.input-group-mask>`, `<x-form.select>`, `<x-form.radio>`, `<x-form.text-area>`, `<x-form.button-submit>`, `<x-section.page>`, `<x-section.datatable-no-data>`).
  - **Model Convention**: nama tabel singular (`product_category`, `product`), `$guarded` eksplisit dengan `$fillable = []`, `casts()` method, `SoftDeletes`, `boot()` hooks untuk audit `created_by` / `updated_by` / `deleted_by`, `resolveRouteBinding()` dengan `Crypt::decrypt()`, accessor `encrypted_id` & `status_badge`, serta query scope `scopeActive()`.
  - **Query Performance**: setiap query Eloquent dan relasi eager loading (`with()`) menggunakan `select()` kolom secara eksplisit, serta allowlist kolom sorting pada endpoint DataTables.

---

## Teknologi yang Digunakan

| Komponen | Teknologi |
| --- | --- |
| Backend | PHP 8.3+, Laravel 13 |
| Database | MySQL 8.0+ (didukung juga SQLite untuk automated testing) |
| Frontend | HTML5, CSS3, Blade, Bootstrap 5 (Sneat), jQuery 3.6, DataTables, Select2, SweetAlert2, Inputmask |
| Testing | Pest 4 (Feature Tests) |

---

## Persyaratan Sistem

- PHP **>= 8.3** dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
- **Composer** 2.x
- **MySQL** 8.0+ / MariaDB 10.6+
- *(Opsional)* Node.js 18+ & NPM (aset frontend admin panel sudah tersedia di folder `public/`, sehingga aplikasi tetap berjalan tanpa proses build Vite).

---

## Panduan Instalasi

1. **Clone repository**
   ```bash
   git clone <url-repository> pratest
   cd pratest
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Salin file environment**
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Buat database MySQL**
   Buat database baru di MySQL, misalnya `pratest_admin`:
   ```sql
   CREATE DATABASE pratest_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

6. **Sesuaikan konfigurasi `.env` untuk MySQL**
   ```env
   APP_NAME="Pratest Admin"
   APP_URL=http://localhost:8000
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=en
   APP_FAKER_LOCALE=id_ID

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pratest_admin
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. **Jalankan migrasi dan seeder (dummy data)**
   ```bash
   php artisan migrate --seed
   ```

8. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di: `http://localhost:8000` (akan otomatis diarahkan ke halaman login `/login`).

---

## Akun Login Dummy & Data Seeder

Seeder `DatabaseSeeder` otomatis membuat akun dummy serta data contoh **Kategori Produk** dan **Produk** (dilengkapi data tambahan menggunakan **Faker** / factory).

### Akun Login Dummy

| Role | Username | Email | No. HP | Password |
| --- | --- | --- | --- | --- |
| Administrator | `admin` | `admin@pratest.test` | `081234567890` | `12345678` |
| Staff Gudang | `staff` | `staff@pratest.test` | `081234567891` | `12345678` |

> Anda dapat login menggunakan salah satu dari **Username**, **Email**, atau **No. HP**.

### Dummy Data / Faker

- `ProductCategorySeeder`: 6 kategori produk (5 aktif, 1 tidak aktif).
- `ProductSeeder`: 14 produk terstruktur yang berelasi ke kategori di atas + **6 produk acak menggunakan `ProductFactory` (Faker)** sehingga total awal berjumlah **20 produk**.
- Untuk mengulang database dari awal beserta dummy data:
  ```bash
  php artisan migrate:fresh --seed
  ```

---

## Informasi `.env` & Kredensial Third-Party

Aplikasi ini **tidak menggunakan layanan third-party API eksternal** (tidak membutuhkan API key payment gateway, WhatsApp gateway, cloud storage, maupun OAuth eksternal). Seluruh kebutuhan runtime (database, session, cache) berjalan secara lokal menggunakan konfigurasi standar di `.env.example`.

---

## Struktur Database & Relasi

```mermaid
erDiagram
    PRODUCT_CATEGORY ||--o{ PRODUCT : "memiliki banyak"

    PRODUCT_CATEGORY {
        bigint id PK
        string name
        text description
        tinyint status
        timestamp created_at
        timestamp updated_at
        bigint created_by
        bigint updated_by
        bigint deleted_by
        timestamp deleted_at
    }

    PRODUCT {
        bigint id PK
        bigint category_id FK
        string sku UK
        string name
        bigint price
        int stock
        text description
        tinyint status
        timestamp created_at
        timestamp updated_at
        bigint created_by
        bigint updated_by
        bigint deleted_by
        timestamp deleted_at
    }
```

- Tabel `product.category_id` berelasi ke `product_category.id` (`RESTRICT ON DELETE`).
- Penghapusan data menggunakan **Soft Deletes** (`deleted_at`) dan mencatat ID pengguna pada kolom `deleted_by`.

---

## Struktur Folder Utama

```text
app/
├── Enums/                  # Gender, UserRole (string-backed enums)
├── Helpers/Common.php      # Helper tanggal Indonesia, format rupiah, opsi dropdown
├── Http/
│   ├── Controllers/        # AuthController, DashboardController, ProductCategoryController, ProductController
│   └── Requests/           # AuthRequest, ProductCategoryRequest, ProductRequest
├── Models/                 # User, ProductCategory, Product
└── View/Components/        # Form & Section Blade component classes (diadopsi dari Bimonet)
database/
├── factories/              # UserFactory, ProductCategoryFactory, ProductFactory
├── migrations/             # users (extended), product_category, product
└── seeders/                # UserSeeder, ProductCategorySeeder, ProductSeeder, DatabaseSeeder
lang/id/                    # Lokalisasi Bahasa Indonesia (label, button, message, string, validation)
public/                     # Aset Sneat Bootstrap 5, CSS, JS, dan vendors dari Bimonet
resources/views/
├── backend/                # auth, dashboard, product-category, product
├── components/             # Reusable Blade components (Form & Section)
└── layouts/                # auth & backend layout (sidebar, header, footer)
```

---

## Menjalankan Automated Tests

Test suite menggunakan **Pest** dengan database SQLite in-memory (dikonfigurasi di `phpunit.xml`):

```bash
php artisan test --compact
```

Untuk memeriksa dan merapikan format kode PHP sesuai standar project:

```bash
vendor/bin/pint --dirty --format agent
```
