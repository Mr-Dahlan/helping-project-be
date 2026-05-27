# Services API Documentation

Dokumentasi endpoint layanan laundry.

Services digunakan untuk:
- menentukan jenis layanan laundry
- menentukan harga laundry
- menentukan kategori layanan

---

# Endpoint

## Get All Services

```http
GET /api/services
```

---

# Get Detail Service

```http
GET /api/services/{id}
```

---

# Create Service

```http
POST /api/services
```

---

# Headers

```http
Authorization: Bearer TOKEN
Content-Type: application/json
```

---

# Request Body

```json
{
  "nama_layanan": "Cuci Kering",
  "kategori": "regular",
  "harga": 7000,
  "satuan": "kg",
  "deskripsi": "Laundry reguler cuci kering"
}
```

---

# Field Explanation

| Field | Type | Required |
|---|---|---|
| nama_layanan | string | yes |
| kategori | string | yes |
| harga | decimal | yes |
| satuan | string | yes |
| deskripsi | string | no |

---

# Example Categories

| Category |
|---|
| regular |
| express |
| setrika |
| sepatu |
| karpet |
| bedcover |

---

# Example Units

| Unit |
|---|
| kg |
| pcs |
| item |

---

# Update Service

```http
PUT /api/services/{id}
```

---

# Request Body

```json
{
  "nama_layanan": "Cuci Express",
  "kategori": "express",
  "harga": 12000,
  "satuan": "kg",
  "deskripsi": "Laundry express 6 jam"
}
```

---

# Delete Service

```http
DELETE /api/services/{id}
```

---

# Response Success

```json
{
  "success": true,
  "message": "Service berhasil dibuat",
  "data": {
    "id": 1,
    "nama_layanan": "Cuci Kering",
    "kategori": "regular",
    "harga": 7000,
    "satuan": "kg"
  }
}
```

---

# Notes

- Services digunakan pada detail transaksi
- Harga layanan otomatis disimpan ke detail transaksi
- Harga lama transaksi tidak berubah meskipun harga layanan berubah
```