# Reports API Documentation

Dokumentasi endpoint report/laporan laundry.

Report digunakan untuk:
- melihat total pemasukan
- melihat total transaksi
- filter laporan harian
- filter laporan bulanan
- filter laporan tahunan

---

# Endpoint

## Generate Report

```http
POST /api/reports/generate
```

---

# Headers

```http
Authorization: Bearer TOKEN
Content-Type: application/json
```

---

# Report Types

Sistem mendukung:

| Type | Description |
|---|---|
| daily | Laporan harian |
| monthly | Laporan bulanan |
| yearly | Laporan tahunan |

---

# Daily Report

Digunakan untuk mengambil laporan pada tanggal tertentu.

## Body

```json
{
  "type": "daily",
  "date": "2026-05-21"
}
```

---

# Monthly Report

Digunakan untuk mengambil laporan berdasarkan bulan.

## Body

```json
{
  "type": "monthly",
  "month": 5,
  "year": 2026
}
```

---

# Penjelasan

| Field | Description |
|---|---|
| month | Angka bulan (1-12) |
| year | Tahun laporan |

---

# Contoh Month

| Number | Month |
|---|---|
| 1 | January |
| 2 | February |
| 3 | March |
| 4 | April |
| 5 | May |
| 6 | June |
| 7 | July |
| 8 | August |
| 9 | September |
| 10 | October |
| 11 | November |
| 12 | December |

---

# Yearly Report

Digunakan untuk mengambil laporan tahunan.

## Body

```json
{
  "type": "yearly",
  "year": 2026
}
```

---

# Response Success

```json
{
  "success": true,
  "data": {
    "type": "monthly",
    "total_income": 2500000,
    "total_transactions": 125,
    "transactions": []
  }
}
```

---

# Automatic Calculations

Sistem otomatis akan:

- menghitung total pemasukan
- menghitung total transaksi
- mengambil transaksi berdasarkan filter
- hanya menghitung transaksi dengan status `paid`

---

# Validation Rules

| Field | Validation |
|---|---|
| type | required |
| date | required jika type=daily |
| month | required jika type=monthly |
| year | required jika type=monthly/yearly |

---

# Validation Error Example

```json
{
  "message": "The month field is required when type is monthly."
}
```

---

# GET Reports

## Semua Report

```http
GET /api/reports
```

---

## Detail Report

```http
GET /api/reports/{id}
```

---

# DELETE Report

```http
DELETE /api/reports/{id}
```

---

# Notes

- Endpoint menggunakan Sanctum Authentication
- User wajib login
- Gunakan Bearer Token
- Report hanya menghitung transaksi dengan status `paid`
- Monthly report menggunakan angka bulan (`1-12`)
- Data report berasal dari table `transaksis`

---

# Example Workflow

## Generate Monthly Report

```json
{
  "type": "monthly",
  "month": 5,
  "year": 2026
}
```

Sistem akan:
- mengambil semua transaksi bulan Mei 2026
- menghitung total income
- menghitung total transaksi
- mengembalikan hasil laporan