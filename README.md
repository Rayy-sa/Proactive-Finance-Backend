# ⚙️ Proactive Finance — Backend

> REST API backend untuk aplikasi Manajemen Keuangan Pribadi, dibangun menggunakan **Laravel 13**, **PHP 8.3+**, dan **PostgreSQL** dengan fitur autentikasi **Sanctum**.

---

## 📋 Daftar Isi

- [Tentang](#-tentang)
- [Tech Stack](#-tech-stack)
- [Struktur Folder](#-struktur-folder)
- [Arsitektur Aplikasi](#-arsitektur-aplikasi)
- [Database](#-database)
- [API Endpoints](#-api-endpoints)
- [Controllers](#-controllers)
- [Models](#-models)
- [Factories & Seeders](#-factories--seeders)
- [Konfigurasi](#-konfigurasi)
- [Utility Scripts](#-utility-scripts)
- [Testing](#-testing)
- [Instalasi & Menjalankan](#-instalasi--menjalankan)
- [Catatan Pengembangan](#-catatan-pengembangan)

---

## 🧐 Tentang

Backend ini berfungsi sebagai **REST API** yang menyediakan layanan CRUD untuk manajemen keuangan pribadi. API melayani frontend React SPA dan dapat berkomunikasi dengan ML Service (FastAPI) untuk analisis prediktif.

### Tanggung Jawab Utama:
- 📦 CRUD kategori pengeluaran/pemasukan
- 💳 CRUD transaksi keuangan + reset harian
- 💰 Manajemen limit pengeluaran bulanan
- 🔐 Infrastruktur autentikasi (Sanctum — tersedia, belum diaktifkan)
- 🗄️ Persistensi data ke PostgreSQL
- 🏭 Data dummy via Factory & Seeder

---

## 🛠 Tech Stack

### Dependencies Utama (Production)

| Paket | Versi | Fungsi |
|-------|-------|--------|
| **PHP** | ^8.3 | Runtime bahasa pemrograman |
| **laravel/framework** | ^13.7 | Framework web utama |
| **laravel/sanctum** | ^4.0 | API token authentication |
| **laravel/tinker** | ^3.0 | REPL interaktif Laravel |

### Dev Dependencies

| Paket | Versi | Fungsi |
|-------|-------|--------|
| **phpunit/phpunit** | ^12.5 | Framework testing |
| **fakerphp/faker** | ^1.23 | Generator data dummy |
| **laravel/pint** | ^1.27 | PHP code style fixer |
| **laravel/pail** | ^1.2.5 | Real-time log viewer |
| **laravel/pao** | ^1.0.6 | Laravel dev tools |
| **mockery/mockery** | ^1.6 | Mocking library untuk testing |
| **nunomaduro/collision** | ^8.6 | Error reporting CLI |

### Node.js Dependencies (Asset Pipeline)

| Paket | Versi | Fungsi |
|-------|-------|--------|
| **vite** | ^8.0 | Build tool |
| **laravel-vite-plugin** | ^3.1 | Integrasi Vite + Laravel |
| **tailwindcss** | ^4.0 | CSS framework (backend views) |
| **@tailwindcss/vite** | ^4.0 | Plugin Vite untuk Tailwind |
| **concurrently** | ^9.0 | Menjalankan multi-proses bersamaan |

### Database & Infrastruktur

| Teknologi | Fungsi |
|-----------|--------|
| **PostgreSQL** | Database utama (production) |
| **SQLite** | Database testing (in-memory, via PHPUnit) |

---

## 📁 Struktur Folder

```
backend/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php                # Base controller
│   │       └── Api/
│   │           ├── CategoryController.php    # CRUD kategori
│   │           ├── TransactionController.php # CRUD transaksi + reset harian
│   │           └── SpendingLimitController.php # Baca/ubah limit
│   ├── Models/
│   │   ├── User.php              # Model user (Authenticatable)
│   │   ├── Category.php          # Model kategori
│   │   ├── Transaction.php       # Model transaksi
│   │   └── SpendingLimit.php     # Model limit pengeluaran
│   └── Providers/
│       └── AppServiceProvider.php # Service provider utama
│
├── config/
│   ├── app.php                   # Konfigurasi aplikasi
│   ├── cors.php                  # CORS (allow all origins)
│   ├── database.php              # Koneksi database (pgsql aktif)
│   ├── sanctum.php               # Konfigurasi Sanctum
│   └── ...                       # (auth, cache, logging, mail, dll.)
│
├── database/
│   ├── factories/
│   │   ├── UserFactory.php       # Factory user
│   │   ├── CategoryFactory.php   # Factory kategori (kosong)
│   │   ├── TransactionFactory.php # Factory transaksi (10rb-500rb)
│   │   └── SpendingLimitFactory.php # Factory limit (5jt/bulan)
│   ├── migrations/
│   │   ├── create_users_table.php
│   │   ├── create_cache_table.php
│   │   ├── create_jobs_table.php
│   │   ├── create_categories_table.php
│   │   ├── create_transactions_table.php
│   │   ├── create_spending_limits_table.php
│   │   ├── create_personal_access_tokens_table.php
│   │   └── add_icon_to_categories_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php     # Seeder utama (orchestrator)
│       ├── CategorySeeder.php     # 5 kategori default
│       ├── TransactionSeeder.php  # Kosong (via factory di DatabaseSeeder)
│       └── SpendingLimitSeeder.php # Kosong (via factory di DatabaseSeeder)
│
├── routes/
│   ├── api.php                   # Route API (9 endpoint)
│   ├── web.php                   # Route web (welcome page)
│   └── console.php               # Artisan commands (inspire)
│
├── tests/
│   ├── TestCase.php              # Base test class
│   ├── Feature/ExampleTest.php   # Feature test contoh
│   └── Unit/ExampleTest.php      # Unit test contoh
│
├── fix_icons.php                 # Script utility: assign emoji ke kategori
├── test.php                      # Script utility: test POST transaksi via cURL
├── .env                          # Environment aktif (PostgreSQL)
├── .env.example                  # Template environment
├── composer.json                 # Dependencies PHP
├── package.json                  # Dependencies Node.js
├── vite.config.js                # Konfigurasi Vite (Laravel plugin)
└── phpunit.xml                   # Konfigurasi PHPUnit
```

---

## 🏗 Arsitektur Aplikasi

```
Request HTTP
    │
    ▼
┌─────────────────────┐
│   routes/api.php    │  ← Definisi endpoint
└─────────┬───────────┘
          │
          ▼
┌─────────────────────────────┐
│   Controllers (Api/)        │  ← Business logic + validasi
│   • CategoryController      │
│   • TransactionController   │
│   • SpendingLimitController │
└─────────┬───────────────────┘
          │
          ▼
┌─────────────────────┐
│   Eloquent Models   │  ← ORM layer
│   • Category        │
│   • Transaction     │
│   • SpendingLimit   │
│   • User            │
└─────────┬───────────┘
          │
          ▼
┌─────────────────────┐
│   PostgreSQL        │  ← Database (proactive_finance)
│   Port: 5432        │
└─────────────────────┘
```

### Pola Arsitektur

- **Pola:** MVC tanpa View (API-only, JSON response)
- **ORM:** Eloquent (semua model menggunakan `$guarded = []`)
- **Validasi:** Inline di controller via `$request->validate()`
- **Response:** JSON langsung dari controller (tanpa Resource/Transformer)
- **Auth:** User hardcoded `user_id = 1` (prototype mode)

---

## 🗄 Database

### Konfigurasi Koneksi

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=proactive_finance
DB_USERNAME=postgres
DB_PASSWORD=*****
```

### Entity Relationship Diagram

```
┌─────────────┐       ┌─────────────────┐       ┌──────────────┐
│   users     │──1:N──│  transactions   │──N:1──│  categories  │
│             │       │                 │       │              │
│ id          │       │ id              │       │ id           │
│ name        │       │ user_id (FK)    │       │ name         │
│ email       │       │ category_id (FK)│       │ icon         │
│ password    │       │ amount          │       │ type         │
│             │       │ transaction_date│       │ color_hex    │
│             │       │ description     │       │              │
│             │       │ is_anomaly      │       │              │
├─────────────┤       └─────────────────┘       └──────────────┘
│   1:1       │
├─────────────┤
│             │       ┌──────────────────────┐
│             │──1:1──│  spending_limits     │
│             │       │                      │
│             │       │ id                   │
│             │       │ user_id (FK)         │
│             │       │ daily_limit          │
│             │       │ monthly_limit        │
│             │       │ alert_thresholds     │
│             │       └──────────────────────┘
└─────────────┘

┌──────────────────────────┐
│  personal_access_tokens  │  ← Sanctum (untuk auth masa depan)
│                          │
│ id                       │
│ tokenable_type (morph)   │
│ tokenable_id (morph)     │
│ name                     │
│ token (unique)           │
│ abilities                │
│ last_used_at             │
│ expires_at               │
└──────────────────────────┘
```

### Detail Tabel

#### `categories`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| `id` | BIGINT | PK, AUTO | Primary key |
| `name` | VARCHAR(100) | NOT NULL | Nama kategori |
| `icon` | VARCHAR(10) | NULLABLE | Emoji icon |
| `type` | VARCHAR(50) | NOT NULL | `'income'` atau `'expense'` |
| `color_hex` | VARCHAR(7) | NULLABLE | Warna hex |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

#### `transactions`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| `id` | BIGINT | PK, AUTO | Primary key |
| `user_id` | BIGINT | FK → users, CASCADE | Relasi user |
| `category_id` | BIGINT | FK → categories, SET NULL | Relasi kategori |
| `amount` | DECIMAL(15,2) | NOT NULL | Nominal transaksi |
| `transaction_date` | DATE | NOT NULL | Tanggal transaksi |
| `description` | TEXT | NULLABLE | Catatan opsional |
| `is_anomaly` | BOOLEAN | DEFAULT false | Penanda anomali ML |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

#### `spending_limits`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|------------|------------|
| `id` | BIGINT | PK, AUTO | Primary key |
| `user_id` | BIGINT | FK → users, CASCADE | Relasi user |
| `daily_limit` | DECIMAL(15,2) | NULLABLE | Limit harian |
| `monthly_limit` | DECIMAL(15,2) | NULLABLE | Limit bulanan |
| `alert_thresholds` | JSONB | DEFAULT [80,90,100] | Batas peringatan (%) |
| `created_at` | TIMESTAMP | | |
| `updated_at` | TIMESTAMP | | |

### Migrasi (Urutan Kronologis)

| # | Migration | Tanggal | Aksi |
|---|-----------|---------|------|
| 1 | `create_users_table` | Bawaan Laravel | Tabel users, password_reset_tokens, sessions |
| 2 | `create_cache_table` | Bawaan Laravel | Tabel cache, cache_locks |
| 3 | `create_jobs_table` | Bawaan Laravel | Tabel jobs, job_batches, failed_jobs |
| 4 | `create_categories_table` | 2026-05-09 | Tabel kategori (name, type, color_hex) |
| 5 | `create_transactions_table` | 2026-05-09 | Tabel transaksi + FK ke users & categories |
| 6 | `create_spending_limits_table` | 2026-05-09 | Tabel limit + alert_thresholds JSONB |
| 7 | `create_personal_access_tokens_table` | 2026-05-10 | Tabel PAT untuk Sanctum |
| 8 | `add_icon_to_categories_table` | 2026-05-16 | Tambah kolom `icon` ke categories |

---

## 🔌 API Endpoints

### Route Definitions (`routes/api.php`)

Base URL: `http://127.0.0.1:8000/api`

#### Kategori (`/categories`)

| Method | URI | Controller@Method | Deskripsi |
|--------|-----|-------------------|-----------|
| `GET` | `/categories` | `CategoryController@index` | Ambil semua kategori |
| `POST` | `/categories` | `CategoryController@store` | Buat kategori baru |
| `DELETE` | `/categories/{category}` | `CategoryController@destroy` | Hapus kategori |

#### Transaksi (`/transactions`)

| Method | URI | Controller@Method | Deskripsi |
|--------|-----|-------------------|-----------|
| `GET` | `/transactions` | `TransactionController@index` | Ambil semua transaksi (ASC) |
| `POST` | `/transactions` | `TransactionController@store` | Simpan transaksi baru |
| `DELETE` | `/transactions/{transaction}` | `TransactionController@destroy` | Hapus transaksi |
| `POST` | `/transactions/reset-daily` | `TransactionController@resetDaily` | Hapus transaksi hari ini |

#### Spending Limit (`/limit`)

| Method | URI | Controller@Method | Deskripsi |
|--------|-----|-------------------|-----------|
| `GET` | `/limit` | `SpendingLimitController@index` | Ambil limit bulanan |
| `PUT` | `/limit` | `SpendingLimitController@update` | Update limit bulanan |

> **Catatan:** Semua endpoint bersifat **publik** (tanpa middleware auth). Sanctum tersedia tapi belum diaktifkan.

### Contoh Request & Response

#### POST `/api/transactions`

**Request:**
```json
{
  "categoryId": "2",
  "amount": 50000,
  "date": "2026-05-10T12:00:00.000Z",
  "description": "Makan siang"
}
```

**Response (201):**
```json
{
  "id": 31,
  "categoryId": "2",
  "amount": 50000,
  "date": "2026-05-10T12:00:00.000Z",
  "description": "Makan siang"
}
```

#### POST `/api/categories`

**Request:**
```json
{
  "name": "Kesehatan",
  "icon": "🏥",
  "type": "expense"
}
```

**Response (201):**
```json
{
  "id": "6",
  "name": "Kesehatan",
  "icon": "🏥",
  "type": "expense"
}
```

---

## 🎮 Controllers

### `CategoryController`

| Method | Aksi | Validasi | Response |
|--------|------|----------|----------|
| `index()` | Ambil semua kategori | — | Array objek `{id, name, icon, type}` |
| `store()` | Buat kategori baru | name: required, string, max:255; icon: required, string, max:10; type: required, in:expense,income | Objek kategori (201) |
| `destroy()` | Hapus kategori | Route model binding | null (204) |

**Catatan:** ID dikembalikan sebagai `string` untuk kompatibilitas dengan frontend React.

### `TransactionController`

| Method | Aksi | Validasi | Response |
|--------|------|----------|----------|
| `index()` | Ambil semua, urut ASC by date | — | Array objek `{id, categoryId, amount, date, description}` |
| `store()` | Simpan transaksi baru | categoryId: required; amount: required, numeric; date: required, date; description: nullable, string | Objek transaksi (201) |
| `destroy()` | Hapus transaksi | Route model binding | null (204) |
| `resetDaily()` | Hapus transaksi hari ini (user_id=1) | — | `{message: "..."}` |

**Mapping Field:** Controller melakukan mapping dari nama kolom database (`category_id`, `transaction_date`) ke format frontend (`categoryId`, `date`).

### `SpendingLimitController`

| Method | Aksi | Validasi | Response |
|--------|------|----------|----------|
| `index()` | Ambil limit, auto-create jika belum ada | — | `{limit: 5000000}` |
| `update()` | Update limit bulanan | limit: required, numeric | `{limit: <value>}` |

**Perilaku Auto-Create:** Jika belum ada record `spending_limits`, method `index()` otomatis membuat record dengan `monthly_limit = 5000000` untuk `user_id = 1`.

---

## 📦 Models

Semua model menggunakan `$guarded = []` (mass assignment tidak dibatasi) dan trait `HasFactory`.

### `User`
- Extends `Authenticatable`
- Traits: `HasFactory`, `Notifiable`
- Fillable (via attribute): `name`, `email`, `password`
- Hidden (via attribute): `password`, `remember_token`
- Casts: `email_verified_at → datetime`, `password → hashed`

### `Category`
- Fields: `name`, `icon`, `type`, `color_hex`
- Type enum: `'income'` | `'expense'`

### `Transaction`
- Fields: `user_id`, `category_id`, `amount`, `transaction_date`, `description`, `is_anomaly`
- FK: `user_id → users (CASCADE)`, `category_id → categories (SET NULL)`

### `SpendingLimit`
- Fields: `user_id`, `daily_limit`, `monthly_limit`, `alert_thresholds`
- FK: `user_id → users (CASCADE)`
- `alert_thresholds`: JSONB array persentase `[80, 90, 100]`

---

## 🏭 Factories & Seeders

### Factories

#### `TransactionFactory`
```php
'user_id'          → User::factory()
'category_id'      → Random expense category
'amount'           → randomFloat(2, 10000, 500000)  // Rp 10rb - 500rb
'transaction_date' → dateTimeBetween('-1 month', 'now')
'description'      → sentence(3)
'is_anomaly'       → boolean(5)  // 5% kemungkinan anomali
```

#### `SpendingLimitFactory`
```php
'user_id'          → User::factory()
'daily_limit'      → 200000      // Rp 200rb
'monthly_limit'    → 5000000     // Rp 5jt
'alert_thresholds' → [80, 90, 100]
```

### Seeders

#### `DatabaseSeeder` (Orchestrator)
Urutan eksekusi:
1. `CategorySeeder` → 5 kategori default
2. Buat 1 Demo User (`demo@example.com` / `password`)
3. Buat 1 SpendingLimit untuk user
4. Buat 30 Transaction dummy untuk user

#### `CategorySeeder`
5 kategori default:

| Nama | Tipe | Warna | Icon |
|------|------|-------|------|
| Gaji | income | `#10b981` (Emerald) | 💰 |
| Makanan | expense | `#f59e0b` (Amber) | 🍔 |
| Transportasi | expense | `#3b82f6` (Blue) | 🚗 |
| Hiburan | expense | `#8b5cf6` (Violet) | 🎬 |
| Belanja | expense | `#ec4899` (Pink) | 🛍️ |

> **Catatan:** Icon di-assign via `fix_icons.php`, bukan langsung di seeder.

---

## ⚙️ Konfigurasi

### Environment (`.env`)

| Variabel | Nilai | Keterangan |
|----------|-------|------------|
| `APP_ENV` | `local` | Mode development |
| `APP_DEBUG` | `true` | Debug aktif |
| `DB_CONNECTION` | `pgsql` | PostgreSQL |
| `DB_HOST` | `127.0.0.1` | Localhost |
| `DB_PORT` | `5432` | Port default PostgreSQL |
| `DB_DATABASE` | `proactive_finance` | Nama database |
| `SESSION_DRIVER` | `database` | Session via DB |
| `QUEUE_CONNECTION` | `database` | Queue via DB |
| `CACHE_STORE` | `database` | Cache via DB |

### CORS (`config/cors.php`)

```php
'paths'           => ['api/*', 'sanctum/csrf-cookie']
'allowed_methods' => ['*']
'allowed_origins' => ['*']    // Allow semua origin
'allowed_headers' => ['*']
'supports_credentials' => false
```

> **Catatan:** CORS dikonfigurasi untuk menerima request dari semua origin (`*`). Untuk produksi, sebaiknya dibatasi ke domain frontend saja.

### Sanctum (`config/sanctum.php`)

- Stateful domains: `localhost`, `127.0.0.1:8000`
- Guard: `web`
- Token expiration: `null` (tidak expire)

### PHPUnit (`phpunit.xml`)

Testing menggunakan **SQLite in-memory** untuk performa:
```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

### Vite (`vite.config.js`)

```javascript
plugins: [
  laravel({
    input: ['resources/css/app.css', 'resources/js/app.js'],
    refresh: true,
    fonts: [bunny('Instrument Sans', { weights: [400, 500, 600] })]
  }),
  tailwindcss()
]
```

---

## 🔧 Utility Scripts

### `fix_icons.php`
Script untuk meng-assign emoji icon ke kategori yang sudah ada di database.

```bash
php fix_icons.php
```

Mapping icon:
| Kategori | Icon |
|----------|------|
| Gaji | 💰 |
| Makanan | 🍔 |
| Transportasi | 🚗 |
| Hiburan | 🎬 |
| Belanja | 🛍️ |
| Lainnya | 📦 (default) |

### `test.php`
Script untuk testing POST transaksi via cURL langsung ke API.

```bash
php test.php
```

Mengirim POST request ke `http://127.0.0.1:8000/api/transactions` dengan data sample.

---

## 🧪 Testing

### Framework: PHPUnit 12

```bash
# Jalankan semua test
php artisan test

# Atau via composer
composer test
```

### Struktur Test
```
tests/
├── TestCase.php          # Base class (CreatesApplication)
├── Feature/
│   └── ExampleTest.php   # Test fitur contoh
└── Unit/
    └── ExampleTest.php   # Test unit contoh
```

> **Status:** Hanya test contoh bawaan Laravel. Belum ada test khusus untuk API endpoints.

---

## 🚀 Instalasi & Menjalankan

### Prasyarat

| Software | Versi | Cek |
|----------|-------|-----|
| PHP | 8.3+ | `php -v` |
| Composer | 2.x | `composer -V` |
| PostgreSQL | 15+ | `psql --version` |
| Node.js | 18+ | `node -v` |

### Langkah Instalasi

```bash
# 1. Masuk ke direktori backend
cd backend

# 2. Install dependencies PHP
composer install

# 3. Install dependencies Node.js
npm install

# 4. Salin environment file
cp .env.example .env

# 5. Konfigurasi database di .env
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=proactive_finance
# DB_USERNAME=postgres
# DB_PASSWORD=your_password

# 6. Buat database PostgreSQL
# psql -U postgres -c "CREATE DATABASE proactive_finance;"

# 7. Generate application key
php artisan key:generate

# 8. Jalankan migrasi
php artisan migrate

# 9. (Opsional) Seed data dummy
php artisan db:seed

# 10. (Opsional) Assign icon emoji ke kategori
php fix_icons.php

# 11. Jalankan server
php artisan serve
# Server berjalan di http://127.0.0.1:8000
```

### Menjalankan Semua Layanan Sekaligus

```bash
composer dev
```

Menjalankan secara bersamaan:
- 🖥️ `php artisan serve` — Server Laravel
- ⚡ `php artisan queue:listen` — Queue worker
- 📋 `php artisan pail` — Real-time log viewer
- 🎨 `npm run dev` — Vite dev server

---

## 📝 Catatan Pengembangan

### Area untuk Improvement

| Area | Status Saat Ini | Rekomendasi |
|------|----------------|-------------|
| Authentication | Hardcoded `user_id = 1` | Implementasi Sanctum token auth |
| Authorization | Tidak ada | Tambahkan Policy/Gate per resource |
| Validation | Inline di controller | Gunakan Form Request classes |
| Response Format | Manual mapping di controller | Gunakan API Resource/Transformer |
| Error Handling | Default Laravel | Custom exception handler + JSON errors |
| Rate Limiting | Tidak ada | Tambahkan throttle middleware |
| API Versioning | Tidak ada prefix | Gunakan `/api/v1/` prefix |
| Logging | Default stack | Tambahkan audit log untuk transaksi |
| Caching | Tidak ada | Cache response GET untuk performa |
| Testing | Hanya contoh bawaan | Tambahkan Feature test per endpoint |
| ML Integration | Belum terhubung | Panggil ML Service dari controller |
| Soft Delete | Tidak ada | Implementasi soft delete untuk transaksi |

---

<div align="center">

**Backend Proactive Finance** · Laravel 13 · PHP 8.3+ · PostgreSQL

</div>
