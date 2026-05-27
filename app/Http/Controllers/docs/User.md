# Users API Documentation

Dokumentasi endpoint users/staff laundry.

Users digunakan untuk:
- login sistem
- mengelola pegawai/admin
- pencatat transaksi laundry

---

# User Roles

| Role | Description |
|---|---|
| owner | Pemilik laundry |
| admin | Admin laundry |
| cashier | Kasir |

---

# Endpoint

## Register User

```http
POST /api/register
```

---

# Headers

```http
Content-Type: application/json
```

---

# Request Body

```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "08123456789",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "admin"
}
```

---

# Field Explanation

| Field | Type | Required |
|---|---|---|
| name | string | yes |
| email | string | yes |
| phone | string | no |
| password | string | yes |
| password_confirmation | string | yes |
| role | string | no |

---

# Default Role

Jika role tidak dikirim:

```text
cashier
```

---

# Login User

```http
POST /api/login
```

---

# Request Body

```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

---

# Login Success Response

```json
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "admin"
    },
    "token": "TOKEN"
  }
}
```

---

# Logout

```http
POST /api/logout
```

---

# Headers

```http
Authorization: Bearer TOKEN
```

---

# Notes

- Authentication menggunakan Laravel Sanctum
- Semua endpoint protected wajib menggunakan Bearer Token
- Password otomatis di-hash