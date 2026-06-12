# 🌴 Vacation Planner

Aplikasi web ringan untuk ngerencanain liburan — trip, itinerary harian, dan budget tracker. No login, no framework, langsung gas.

**Stack:** PHP 8+ · MariaDB · Vanilla JS · PDO

---

## Daftar Isi

- [Struktur Folder](#struktur-folder)
- [Cara Clone & Setup](#cara-clone--setup)
- [Setup Database di HeidiSQL](#setup-database-di-heidisql)
- [Flowchart Aplikasi](#flowchart-aplikasi)
- [UML — Entity Relationship](#uml--entity-relationship)
- [UML — Sequence Diagram](#uml--sequence-diagram)
- [Dokumentasi API](#dokumentasi-api)
- [Screenshot UI](#screenshot-ui)

---

## Struktur Folder

```
vacation-planner/
├── index.php               # Entry point (redirect ke views)
├── api.php                 # Semua API endpoint (switch action)
├── db.php                  # Koneksi MariaDB via PDO + auto-migrate
└── views/
    └── index.dashboard.php # Dashboard utama (HTML + CSS + JS)
```

---

## Cara Clone & Setup

### 1. Prasyarat

| Tool | Versi |
|---|---|
| XAMPP / Laragon | Terbaru |
| PHP | 8.0+ |
| MariaDB | 10.4+ |
| Git | Terbaru |
| HeidiSQL | Terbaru (opsional) |

### 2. Clone Repository

```bash
# Clone ke folder htdocs (XAMPP)
cd C:/xampp/htdocs
git clone https://github.com/jojohyperbackend-hub/ATAXvacation-planner.git

# atau ke folder www (Laragon)
cd C:/laragon/www
git clone https://github.com/jojohyperbackend-hub/ATAXvacation-planner.git
```

### 3. Konfigurasi Database

Buka `db.php`, sesuaikan kredensial:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'vacation_planner');  // nama database
define('DB_USER', 'root');              // username MariaDB
define('DB_PASS', '');                  // password MariaDB (default kosong di XAMPP)
```

### 4. Jalankan

1. Start Apache + MySQL di XAMPP/Laragon
2. Buka browser ke:
   ```
   http://localhost/vacation-planner/views/index.dashboard.php
   ```
3. Tabel `trips` otomatis dibuat saat pertama kali diakses — tidak perlu import SQL manual.

> **Catatan:** Kalau pakai Laragon dengan port custom (misal 8080), akses lewat `http://localhost:8080/vacation-planner/views/index.dashboard.php`

---

## Setup Database di HeidiSQL

### Langkah 1 — Buka HeidiSQL dan Connect

1. Buka **HeidiSQL**
2. Klik **New** di pojok kiri bawah
3. Isi koneksi:
   - **Hostname:** `127.0.0.1`
   - **User:** `root`
   - **Password:** _(kosongkan kalau default XAMPP)_
   - **Port:** `3306`
4. Klik **Open**

### Langkah 2 — Buat Database

Klik tab **Query** (ikon petir), paste script berikut, lalu tekan **F9** atau klik **Run**:

```sql
CREATE DATABASE IF NOT EXISTS vacation_planner
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

### Langkah 3 — Buat Tabel

Pilih database `vacation_planner` di panel kiri, buka tab **Query**, paste dan jalankan:

```sql
USE vacation_planner;

CREATE TABLE IF NOT EXISTS trips (
    id           INT             NOT NULL AUTO_INCREMENT,
    name         VARCHAR(100)    NOT NULL,
    destination  VARCHAR(100)    NOT NULL,
    start_date   DATE            NOT NULL,
    end_date     DATE            NOT NULL,
    budget_total DECIMAL(15, 2)  NOT NULL DEFAULT 0.00,
    persons      INT             NOT NULL DEFAULT 1,
    itinerary    JSON,
    expenses     JSON,
    created_at   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Langkah 4 — (Opsional) Data Dummy untuk Testing

```sql
USE vacation_planner;

INSERT INTO trips (name, destination, start_date, end_date, budget_total, persons, itinerary, expenses)
VALUES
(
  'Liburan Bali',
  'Bali, Indonesia',
  '2025-07-10',
  '2025-07-14',
  5000000,
  2,
  '[
    {"day":1,"time":"09:00","name":"Check-in Hotel","place":"Seminyak","cost":800000,"notes":"Konfirmasi reservasi H-1"},
    {"day":1,"time":"14:00","name":"Pantai Kuta","place":"Kuta, Bali","cost":50000,"notes":"Sewa payung 30rb"},
    {"day":2,"time":"08:00","name":"Snorkeling","place":"Nusa Penida","cost":350000,"notes":"Include transport"}
  ]',
  '[
    {"category":"Transport","desc":"Tiket pesawat PP","amount":1200000},
    {"category":"Akomodasi","desc":"Hotel Seminyak 4 malam","amount":1600000},
    {"category":"Makan","desc":"Makan hari 1","amount":150000}
  ]'
),
(
  'Weekend Yogyakarta',
  'Yogyakarta, Indonesia',
  '2025-08-02',
  '2025-08-04',
  2000000,
  3,
  NULL,
  NULL
);
```

### Langkah 5 — Verifikasi

```sql
SELECT
    id,
    name,
    destination,
    start_date,
    end_date,
    budget_total,
    persons,
    DATEDIFF(end_date, start_date) + 1 AS duration_days,
    created_at
FROM trips;
```

---

## Flowchart Aplikasi

```
┌─────────────────────────────────────────────────────┐
│                   USER BUKA APP                      │
└───────────────────────┬─────────────────────────────┘
                        │
                        ▼
           ┌────────────────────────┐
           │  GET /api?action=      │
           │       get_trips        │
           └────────────┬───────────┘
                        │
              ┌─────────▼──────────┐
              │  Ada trips?        │
              └──┬──────────────┬──┘
               Tidak           Ya
                │               │
                ▼               ▼
        ┌──────────────┐  ┌─────────────────────┐
        │ Empty state  │  │ Render daftar trips  │
        │ + tombol buat│  │ + progress budget    │
        └──────┬───────┘  └──────────┬──────────┘
               │                     │
               ▼                     │
    ┌────────────────────┐           │
    │   BUAT TRIP BARU   │           │
    │  Isi form → Submit │           │
    └────────┬───────────┘           │
             │                       │
             ▼                       │
    ┌────────────────────┐           │
    │ POST create_trip   │           │
    │ Validasi server    │           │
    └───┬────────────────┘           │
        │                            │
   Gagal│                            │ Klik trip
        ▼                            ▼
  ┌──────────┐          ┌──────────────────────────┐
  │ Toast    │          │  GET get_detail?trip_id=N │
  │ error    │          └──────────────┬────────────┘
  └──────────┘                         │
                                       ▼
                          ┌────────────────────────┐
                          │   DETAIL PANEL terbuka  │
                          │   Tab: Itinerary/Budget │
                          └──────────┬─────────────┘
                                     │
                   ┌─────────────────┼──────────────────┐
                   │                 │                   │
                   ▼                 ▼                   ▼
         ┌──────────────┐  ┌────────────────┐  ┌──────────────────┐
         │ Tambah       │  │ Hapus          │  │ Hapus trip       │
         │ Aktivitas    │  │ Aktivitas      │  │ (konfirmasi dulu)│
         │ POST         │  │ POST           │  │ POST delete_trip │
         │ save_itinerary│  │ save_itinerary│  └──────────────────┘
         └──────────────┘  └────────────────┘
                   │
                   ▼
         ┌──────────────────┐
         │ Catat Pengeluaran│
         │ POST save_expenses│
         └──────────────────┘
```

---

## UML — Entity Relationship

```
┌─────────────────────────────────────────────────┐
│                    trips                         │
├──────────────┬──────────────────┬────────────────┤
│ PK  id       │ INT AUTO_INCREMENT│ NOT NULL       │
│     name     │ VARCHAR(100)      │ NOT NULL       │
│     destination│ VARCHAR(100)   │ NOT NULL       │
│     start_date│ DATE            │ NOT NULL       │
│     end_date │ DATE             │ NOT NULL       │
│     budget_total│ DECIMAL(15,2) │ DEFAULT 0      │
│     persons  │ INT              │ DEFAULT 1      │
│     itinerary│ JSON             │ NULLABLE       │
│     expenses │ JSON             │ NULLABLE       │
│     created_at│ TIMESTAMP       │ DEFAULT NOW()  │
└─────────────────────────────────────────────────┘
        │ itinerary (JSON Array)
        │
        └──▶ [
               {
                 "day":   INT,          -- hari ke-N
                 "time":  "HH:MM",      -- jam aktivitas
                 "name":  STRING,       -- nama aktivitas
                 "place": STRING,       -- lokasi
                 "cost":  DECIMAL,      -- estimasi biaya
                 "notes": STRING        -- catatan
               }, ...
             ]

        │ expenses (JSON Array)
        │
        └──▶ [
               {
                 "category": ENUM(Transport|Akomodasi|
                              Makan|Aktivitas|Lain-lain),
                 "desc":     STRING,    -- keterangan
                 "amount":   DECIMAL    -- jumlah (Rp)
               }, ...
             ]
```

---

## UML — Sequence Diagram

### Alur: Buat Trip + Tambah Aktivitas + Catat Pengeluaran

```
Browser              index.dashboard.php        api.php           db.php / MariaDB
   │                         │                     │                     │
   │── buka halaman ────────▶│                     │                     │
   │                         │── GET get_trips ───▶│                     │
   │                         │                     │── SELECT trips ────▶│
   │                         │                     │◀── rows ────────────│
   │                         │◀── JSON {data:[]} ──│                     │
   │◀── render empty state ──│                     │                     │
   │                         │                     │                     │
   │── klik "+ Buat trip" ──▶│                     │                     │
   │◀── buka modal form ─────│                     │                     │
   │                         │                     │                     │
   │── isi form + submit ───▶│                     │                     │
   │                         │── POST create_trip ▶│                     │
   │                         │                     │── validasi input    │
   │                         │                     │── INSERT trips ────▶│
   │                         │                     │◀── lastInsertId ────│
   │                         │◀── {success, id:3} ─│                     │
   │◀── toast "Trip dibuat!" │                     │                     │
   │◀── reload trip list ────│── GET get_trips ───▶│── SELECT ──────────▶│
   │                         │◀── {data:[trip...]}─│◀── rows ────────────│
   │                         │                     │                     │
   │── klik trip card ──────▶│                     │                     │
   │                         │── GET get_detail ──▶│                     │
   │                         │    ?trip_id=3        │── SELECT trips ────▶│
   │                         │                     │◀── row + JSON ──────│
   │                         │◀── {data:{trip...}} │                     │
   │◀── render detail panel ─│                     │                     │
   │                         │                     │                     │
   │── "+ Tambah aktivitas" ─▶│                    │                     │
   │◀── buka modal ──────────│                     │                     │
   │── isi + submit ────────▶│                     │                     │
   │                         │── POST save_itinerary▶│                   │
   │                         │                     │── UPDATE trips ────▶│
   │                         │◀── {success:true} ──│◀── OK ──────────────│
   │◀── toast + re-render ───│                     │                     │
   │                         │                     │                     │
   │── "+ Catat pengeluaran" ▶│                    │                     │
   │◀── buka modal ──────────│                     │                     │
   │── isi + submit ────────▶│                     │                     │
   │                         │── POST save_expenses▶│                    │
   │                         │                     │── UPDATE trips ────▶│
   │                         │◀── {success:true} ──│◀── OK ──────────────│
   │◀── update budget bar ───│                     │                     │
   │                         │                     │                     │
   │── klik "Hapus" trip ───▶│                     │                     │
   │◀── modal konfirmasi ────│                     │                     │
   │── konfirmasi hapus ────▶│                     │                     │
   │                         │── POST delete_trip ▶│                     │
   │                         │                     │── DELETE trips ────▶│
   │                         │◀── {success:true} ──│◀── OK ──────────────│
   │◀── toast "Dihapus" ─────│                     │                     │
```

---

## Dokumentasi API

Base URL: `http://localhost/vacation-planner/api.php`

Semua response mengikuti format:

```json
// Sukses
{ "success": true, "data": { ... } }

// Error
{ "success": false, "error": "Pesan error" }
```

---

### `GET ?action=get_trips`

Ambil semua trip, diurutkan terbaru.

**Request:**
```
GET api.php?action=get_trips
```

**Response 200:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Liburan Bali",
      "destination": "Bali, Indonesia",
      "start_date": "2025-07-10",
      "end_date": "2025-07-14",
      "budget_total": "5000000.00",
      "persons": 2,
      "duration_days": 5,
      "budget_per_day": "1000000.00",
      "created_at": "2025-06-01 10:00:00"
    }
  ]
}
```

---

### `POST ?action=create_trip`

Buat trip baru.

**Request Body:**
```json
{
  "name":         "Liburan Bali",
  "destination":  "Bali, Indonesia",
  "start_date":   "2025-07-10",
  "end_date":     "2025-07-14",
  "budget_total": 5000000,
  "persons":      2
}
```

**Validasi:**
| Field | Rule |
|---|---|
| `name` | Wajib |
| `destination` | Wajib |
| `start_date` | Wajib, format `YYYY-MM-DD` |
| `end_date` | Wajib, tidak boleh sebelum `start_date` |
| `budget_total` | Wajib, tidak boleh negatif |
| `persons` | Wajib, minimal 1 |

**Response 201:**
```json
{
  "success": true,
  "data": { "message": "Trip berhasil dibuat", "id": 3 }
}
```

**Response 422:**
```json
{
  "success": false,
  "error": "Tanggal pulang tidak boleh sebelum tanggal berangkat"
}
```

---

### `POST ?action=delete_trip`

Hapus trip beserta semua data itinerary dan expenses-nya.

**Request Body:**
```json
{ "id": 3 }
```

**Response 200:**
```json
{
  "success": true,
  "data": { "message": "Trip berhasil dihapus" }
}
```

**Response 404:**
```json
{ "success": false, "error": "Trip tidak ditemukan" }
```

---

### `GET ?action=get_detail&trip_id=N`

Ambil detail trip lengkap termasuk itinerary dan expenses.

**Request:**
```
GET api.php?action=get_detail&trip_id=1
```

**Response 200:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Liburan Bali",
    "destination": "Bali, Indonesia",
    "start_date": "2025-07-10",
    "end_date": "2025-07-14",
    "budget_total": "5000000.00",
    "persons": 2,
    "duration_days": 5,
    "budget_per_day": "1000000.00",
    "itinerary": [
      {
        "day": 1,
        "time": "09:00",
        "name": "Check-in Hotel",
        "place": "Seminyak",
        "cost": 800000,
        "notes": "Konfirmasi reservasi H-1"
      }
    ],
    "expenses": [
      {
        "category": "Transport",
        "desc": "Tiket pesawat PP",
        "amount": 1200000
      }
    ],
    "created_at": "2025-06-01 10:00:00"
  }
}
```

---

### `POST ?action=save_itinerary`

Simpan seluruh array itinerary untuk satu trip (replace penuh).

**Request Body:**
```json
{
  "trip_id": 1,
  "itinerary": [
    {
      "day": 1,
      "time": "09:00",
      "name": "Check-in Hotel",
      "place": "Seminyak",
      "cost": 800000,
      "notes": "Konfirmasi reservasi H-1"
    },
    {
      "day": 2,
      "time": "08:00",
      "name": "Snorkeling",
      "place": "Nusa Penida",
      "cost": 350000,
      "notes": "Include transport"
    }
  ]
}
```

**Response 200:**
```json
{
  "success": true,
  "data": { "message": "Itinerary berhasil disimpan" }
}
```

---

### `POST ?action=save_expenses`

Simpan seluruh array expenses untuk satu trip (replace penuh).

**Request Body:**
```json
{
  "trip_id": 1,
  "expenses": [
    {
      "category": "Transport",
      "desc": "Tiket pesawat PP",
      "amount": 1200000
    },
    {
      "category": "Akomodasi",
      "desc": "Hotel Seminyak 4 malam",
      "amount": 1600000
    }
  ]
}
```

**Kategori valid:** `Transport` · `Akomodasi` · `Makan` · `Aktivitas` · `Lain-lain`

**Response 200:**
```json
{
  "success": true,
  "data": { "message": "Expenses berhasil disimpan" }
}
```

---

### Tabel Ringkasan Error

| HTTP Code | Kondisi |
|---|---|
| `200` | OK |
| `201` | Created (create_trip sukses) |
| `400` | Body bukan JSON valid |
| `404` | Trip tidak ditemukan / action tidak ada |
| `405` | Method tidak sesuai (GET vs POST) |
| `422` | Validasi gagal (field kosong, logika tanggal, dll) |
| `500` | Database error / koneksi gagal |

---

## Screenshot UI

> Screenshot di bawah merepresentasikan tampilan aktual aplikasi berdasarkan implementasi `index.dashboard.php`.

### Dashboard — Daftar Trip

```
┌─────────────────────────────────────────────────────────────────┐
│ ██████████████████████████████████████████████████████████████ │
│ █  vacation.                                          planner  █ │  ← Navbar navy
│ ██████████████████████████████████████████████████████████████ │
│                                                                 │
│  Trips kamu                              [ + Buat trip ]        │
│                                                                 │
│ ┌─────────────────────────────────────────────────────────┐    │
│ │  Liburan Bali                          [ Detail → ] [ Hapus ] │
│ │  📍 Bali, Indonesia                                      │    │
│ │  [ 10 Jul — 14 Jul ] [ 5 hari ] [ 2 orang ] [ Rp 5.000.000 ] │
│ │                                                          │    │
│ │  Terpakai                          Rp 2.950.000 / Rp 5.000.000│
│ │  ████████████████████░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░  │    │
│ └─────────────────────────────────────────────────────────┘    │
│                                                                 │
│ ┌─────────────────────────────────────────────────────────┐    │
│ │  Weekend Yogyakarta                    [ Detail → ] [ Hapus ] │
│ │  📍 Yogyakarta, Indonesia                                │    │
│ │  [ 2 Agt — 4 Agt ] [ 3 hari ] [ 3 orang ] [ Rp 2.000.000 ]  │
│ │                                                          │    │
│ │  Terpakai                                  Rp 0 / Rp 2.000.000│
│ │  ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░  │    │
│ └─────────────────────────────────────────────────────────┘    │
└─────────────────────────────────────────────────────────────────┘
```

### Detail Trip — Tab Itinerary

```
┌─────────────────────────────────────────────────────────────────┐
│  Liburan Bali                                    [ ↑ Tutup ]    │
│  Bali, Indonesia · 5 hari · 2 orang                             │
│                                                                 │
│  [ Itinerary ]  Budget                                          │  ← Tab aktif gold underline
│  ─────────────────────────────────────────────────────────────  │
│                                        [ + Tambah aktivitas ]   │
│                                                                 │
│  Hari 1 ─────────────────────────────────────────────────────  │
│  09:00   Check-in Hotel                  Rp 800.000  [ ✕ ]     │
│          Seminyak · Konfirmasi H-1                              │
│  14:00   Pantai Kuta                     Rp 50.000   [ ✕ ]     │
│          Kuta, Bali · Sewa payung 30rb                          │
│                                                                 │
│  Hari 2 ─────────────────────────────────────────────────────  │
│  08:00   Snorkeling                      Rp 350.000  [ ✕ ]     │
│          Nusa Penida · Include transport                        │
└─────────────────────────────────────────────────────────────────┘
```

### Detail Trip — Tab Budget

```
┌─────────────────────────────────────────────────────────────────┐
│  Itinerary  [ Budget ] ←─ aktif                                 │
│  ─────────────────────────────────────────────────────────────  │
│                                         [ + Catat pengeluaran ] │
│                                                                 │
│ ┌─────────────────────────────────────────────────────────┐    │
│ │  Total budget        Terpakai           Sisa             │    │
│ │  Rp 5.000.000        Rp 2.950.000       Rp 2.050.000    │    │
│ │  ─────────────────────────────────────────────────────  │    │
│ │  ████████████████████████░░░░░░░░░░░░░░░░░░░░░░░░░░░░  │    │
│ └─────────────────────────────────────────────────────────┘    │
│                                                                 │
│  TRANSPORT                                                      │
│  ─────── ████████████░░░░░░░░░░░░░░░░░░░  Rp 1.200.000        │
│    │ Tiket pesawat PP                  Rp 1.200.000  [ ✕ ]     │
│                                                                 │
│  AKOMODASI                                                      │
│  ─────── ██████████████████░░░░░░░░░░░░░  Rp 1.600.000        │
│    │ Hotel Seminyak 4 malam            Rp 1.600.000  [ ✕ ]     │
│                                                                 │
│  MAKAN                                                          │
│  ─────── ██░░░░░░░░░░░░░░░░░░░░░░░░░░░░░  Rp 150.000          │
│    │ Makan hari 1                      Rp 150.000   [ ✕ ]      │
└─────────────────────────────────────────────────────────────────┘
```

### Modal — Buat Trip Baru

```
┌─────────────────────────────────────────────────────────────────┐
│  ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░  │
│  ░░   ┌────────────────────────────────────────────────┐  ░░░  │
│  ░░   │  Buat trip baru                           [ ✕ ]│  ░░░  │
│  ░░   │                                               │  ░░░  │
│  ░░   │  NAMA TRIP                                    │  ░░░  │
│  ░░   │  [ Liburan Bali 2025                        ] │  ░░░  │
│  ░░   │                                               │  ░░░  │
│  ░░   │  DESTINASI                                    │  ░░░  │
│  ░░   │  [ Bali, Indonesia                          ] │  ░░░  │
│  ░░   │                                               │  ░░░  │
│  ░░   │  TANGGAL BERANGKAT    TANGGAL PULANG          │  ░░░  │
│  ░░   │  [ 2025-07-10      ]  [ 2025-07-14         ] │  ░░░  │
│  ░░   │                                               │  ░░░  │
│  ░░   │  JUMLAH ORANG         TOTAL BUDGET (RP)       │  ░░░  │
│  ░░   │  [ 2               ]  [ 5000000            ] │  ░░░  │
│  ░░   │                                               │  ░░░  │
│  ░░   │                    [ Batal ]  [ Buat trip ]   │  ░░░  │
│  ░░   └────────────────────────────────────────────────┘  ░░░  │
│  ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░  │
└─────────────────────────────────────────────────────────────────┘
```

### Modal — Konfirmasi Hapus

```
┌─────────────────────────────────────────────────────────────────┐
│  ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░  │
│  ░░░   ┌─────────────────────────────────────────┐   ░░░░░░░  │
│  ░░░   │  Hapus trip?                        [ ✕ ]│   ░░░░░░  │
│  ░░░   │                                          │   ░░░░░░  │
│  ░░░   │  Trip Liburan Bali bakal dihapus         │   ░░░░░░  │
│  ░░░   │  permanen. Nggak bisa di-undo.           │   ░░░░░░  │
│  ░░░   │                                          │   ░░░░░░  │
│  ░░░   │            [ Batal ]  [ Hapus ]          │   ░░░░░░  │
│  ░░░   └─────────────────────────────────────────┘   ░░░░░░  │
│  ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░  │
└─────────────────────────────────────────────────────────────────┘
```

---

## Catatan Keamanan

- Semua query pakai **PDO Prepared Statement** — aman dari SQL Injection
- Input di-escape sebelum di-render ke HTML (`esc()` function)
- Tidak ada autentikasi — **jangan deploy ke public server tanpa tambahan auth**

---

## Out of Scope

- Login / session / multi-user
- Upload file / foto
- Notifikasi / reminder
- Mobile app native