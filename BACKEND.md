# Kindora - Backend

## Deskripsi Proyek

Kindora merupakan aplikasi digital untuk mempermudah penyaluran donasi barang layak pakai. Backend dikembangkan menggunakan Node.js dan Express.js, dengan Supabase PostgreSQL sebagai database.

## Teknologi

- **Node.js:** Menjalankan JavaScript pada server.
- **Express.js:** Mengelola request dan response API.
- **Supabase:** Menyediakan layanan database berbasis PostgreSQL.

## Menjalankan Aplikasi

Untuk memulai server dalam mode pengembangan menggunakan perintah berikut:

```bash
npm run dev
```

URL Server http://localhost:3000 

Alamat tersebut merupakan alamat server lokal, bukan alamat aplikasi yang dapat diakses secara publik.

## Pengelolaan Database

Rancangan tabel database diletakkan pada file:

`backend/supabase/migrations/`

# Entity Relationship Diagram (ERD)

Berikut merupakan rancangan ERD database
Sistem Donasi Barang Layak Pakai Berbasis Cloud (Kindora).

![ERD Kindora](backend/docs/ERD.png)

## Endpoint API

Publik:
- GET / - cek API jalan
- GET /api/health - cek status API
- POST /api/auth/register - daftar, body: nama_lengkap, email, password
- POST /api/auth/login - login, body: email, password, balasan: token JWT
- GET /api/beranda - ringkasan beranda: total donasi tersedia, total kategori, daftar kategori, 6 donasi terbaru
- GET /api/kategori - daftar kategori
- GET /api/donasi - katalog donasi tersedia, query: q (kata kunci, maks 100 karakter), kategori_id (angka, harus ada di database), limit (1-100, default 20), page (minimal 1, default 1), sort (terbaru atau terlama, default terbaru), balasan: data, total, dan pagination
- GET /api/donasi/:id - detail barang, semua status, balasan: data barang, nama_kategori, pemilik (id, nama_lengkap, email)

## Contoh respons Beranda dan katalog

GET /api/beranda, publik, tanpa autentikasi:

```json
{
  "success": true,
  "message": "Ringkasan beranda berhasil diambil.",
  "data": {
    "total_donasi_tersedia": 12,
    "total_kategori": 5,
    "kategori": [{ "id": 1, "nama_kategori": "Pakaian", "keterangan": null }],
    "donasi_terbaru": [{ "id": 3, "nama_barang": "Jaket", "nama_kategori": "Pakaian", "status_donasi": "tersedia" }]
  }
}
```

GET /api/kategori, publik, tanpa autentikasi:

```json
{
  "success": true,
  "message": "Daftar kategori berhasil diambil.",
  "data": [{ "id": 1, "nama_kategori": "Pakaian", "keterangan": null }]
}
```

GET /api/donasi?page=2&limit=20, publik, tanpa autentikasi:

```json
{
  "success": true,
  "message": "Katalog donasi berhasil diambil.",
  "data": [{ "id": 3, "nama_barang": "Jaket", "nama_kategori": "Pakaian", "status_donasi": "tersedia" }],
  "total": 25,
  "pagination": { "total": 25, "page": 2, "limit": 20, "total_pages": 2 }
}
```

GET /api/donasi?kategori_id=99, kategori tidak ada, balasan 422:

```json
{
  "success": false,
  "message": "Validasi gagal.",
  "errors": [{ "field": "kategori_id", "message": "Kategori tidak ditemukan." }]
}
```

GET /api/donasi?page=0, balasan 422:

```json
{
  "success": false,
  "message": "Validasi gagal.",
  "errors": [{ "field": "page", "message": "page harus berupa angka minimal 1." }]
}
```

GET /api/donasi?sort=terlama, urut tanggal terlama dulu, balasan 200 sama seperti katalog biasa.

GET /api/donasi?sort=salah, balasan 422:

```json
{
  "success": false,
  "message": "Validasi gagal.",
  "errors": [{ "field": "sort", "message": "sort harus terbaru atau terlama." }]
}
```

Catatan pagination: kalau total 0, pagination total_pages 0 dan page tetap 1, artinya katalog kosong.

GET /api/user tanpa token, balasan 401:

```json
{
  "success": false,
  "message": "Token autentikasi tidak ditemukan."
}
```

Wajib login, kirim header Authorization: Bearer <token>:
- POST /api/auth/logout - logout, token masuk daftar blokir
- GET /api/user - profil user yang login
- PUT /api/user - ubah nama atau email
- PUT /api/user/password - ganti password, body: password_lama, password_baru
- GET /api/donasi/saya - daftar donasi milik sendiri
- GET /api/donasi/saya/:id - detail donasi milik sendiri
- POST /api/donasi - tambah donasi, multipart/form-data, field gambar opsional (maks 5 MB), body: nama_barang, id_kategori (angka), kondisi_barang (baru, baik, layak_pakai), lokasi_barang, deskripsi_barang opsional
- PUT /api/donasi/:id - ubah donasi milik sendiri, hanya saat status tersedia, multipart/form-data, semua field opsional, gambar boleh diganti
- DELETE /api/donasi/:id - hapus donasi milik sendiri, hanya saat status tersedia dan tidak ada pengajuan yang masih menunggu

## Seeder

Isi data awal kategori:

```bash
npm run seed
```

Seeder bisa dijalankan ulang, kategori tidak dobel.
