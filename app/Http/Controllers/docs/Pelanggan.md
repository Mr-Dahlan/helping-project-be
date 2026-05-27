# Customers API Documentation

Dokumentasi endpoint customers/pelanggan laundry.

Customers digunakan untuk:
- menyimpan data pelanggan
- mempermudah transaksi laundry
- menyimpan histori customer

---

# Endpoint

## Get All Customers

```http
GET /api/customers
```

---

# Get Detail Customer

```http
GET /api/customers/{id}
```

---

# Create Customer

```http
POST /api/customers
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
  "name": "Andi",
  "phone": "08123456789",
  "address": "Surabaya"
}
```

---

# Field Explanation

| Field | Type | Required |
|---|---|---|
| name | string | yes |
| phone | string | no |
| address | string | no |

---

# Update Customer

```http
PUT /api/customers/{id}
```

---

# Request Body

```json
{
  "name": "Andi Saputra",
  "phone": "08123456789",
  "address": "Sidoarjo"
}
```

---

# Delete Customer

```http
DELETE /api/customers/{id}
```

---

# Response Success

```json
{
  "success": true,
  "message": "Customer berhasil dibuat",
  "data": {
    "id": 1,
    "name": "Andi",
    "phone": "08123456789",
    "address": "Surabaya"
  }
}
```

---

# Notes

- Customer dapat digunakan saat membuat order
- Customer bersifat opsional pada transaksi
- Order tetap bisa dibuat tanpa customer tersimpan