# Orders API Documentation

Dokumentasi endpoint order/transaksi laundry.

Order digunakan untuk:
- membuat transaksi laundry
- menyimpan layanan yang dipilih customer
- menghitung total harga otomatis
- menyimpan detail transaksi

---

# Endpoint

## Create Order

```http
POST /api/orders
```

---

# Headers

```http
Authorization: Bearer TOKEN
Content-Type: application/json
```

---

# Request Body

## Menggunakan Customer Yang Sudah Ada

Jika customer sudah tersimpan di database (`pelanggans`), gunakan:

```json
{
  "pelanggan_id": 1,
  "tanggal_terima": "2026-05-30",

  "details": [
    {
      "layanan_id": 1,
      "jumlah": 2.5
    }
  ]
}
```

---

# Penjelasan Field

| Field | Type | Required | Description |
|---|---|---|---|
| pelanggan_id | integer | nullable | ID customer dari table `pelanggans` |
| tanggal_terima | date | yes | Tanggal laundry selesai |
| details | array | yes | List layanan laundry |
| details[].layanan_id | integer | yes | ID layanan dari table `layanans` |
| details[].jumlah | decimal | yes | Jumlah/KG laundry |

---

# Menggunakan Customer Manual

Jika customer belum tersimpan di database:

```json
{
  "nama_pelanggan": "Andi",
  "nomor_hp": "08123456789",
  "alamat": "Surabaya",

  "tanggal_terima": "2026-05-30",

  "details": [
    {
      "layanan_id": 1,
      "jumlah": 3
    }
  ]
}
```

---

# Penjelasan Customer Manual

| Field | Type | Required |
|---|---|---|
| nama_pelanggan | string | nullable |
| nomor_hp | string | nullable |
| alamat | string | nullable |

Field ini digunakan jika customer tidak disimpan ke database pelanggan.

---

# Response Success

```json
{
  "success": true,
  "message": "Order berhasil dibuat",
  "data": {
    "id": 1,
    "invoice": "INV-682E49F7C2D1A",
    "total_price": "22500.00",
    "total_item": "3.50",
    "status_pembayaran": "pending",
    "status_laundry": "process"
  }
}
```

---

# Automatic Calculations

Sistem otomatis akan:

- menghitung subtotal setiap layanan
- menghitung total transaksi
- membuat invoice
- menyimpan detail transaksi
- menyimpan harga snapshot layanan

---

# Status Pembayaran

| Status | Description |
|---|---|
| pending | Belum dibayar |
| paid | Sudah dibayar |

---

# Status Laundry

| Status | Description |
|---|---|
| received | Laundry diterima |
| process | Sedang diproses |
| ready | Siap diambil |
| taken | Sudah diambil |

---

# Validation Errors

## layanan_id tidak ditemukan

```json
{
  "message": "The selected details.0.layanan_id is invalid."
}
```

Penyebab:
- layanan belum ada di database
- ID layanan salah

Solusi:
- cek endpoint `GET /api/services`

---

# GET Orders

## Semua Order

```http
GET /api/orders
```

---

## Detail Order

```http
GET /api/orders/{id}
```

---

# DELETE Order

```http
DELETE /api/orders/{id}
```

---

# Database Relations

Order berelasi dengan:

| Table | Relation |
|---|---|
| users | user pencatat transaksi |
| pelanggans | customer laundry |
| detail_transaksis | detail layanan |
| layanans | layanan laundry |

---

# Notes

- Endpoint menggunakan authentication Sanctum
- User wajib login
- Gunakan Bearer Token
- `jumlah` mendukung decimal seperti `2.5 KG`
- `total_price` dihitung otomatis
- `invoice` dibuat otomatis oleh sistem