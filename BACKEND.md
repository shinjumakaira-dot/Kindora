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

Env `CORS_ORIGIN` berisi daftar origin frontend yang diizinkan mengakses API, dipisah koma, contoh `https://frontend.example,http://localhost:8000`. Kalau env itu kosong, semua origin diizinkan. Endpoint login, register, dan reset password dibatasi 30 percobaan per IP dalam 15 menit, forgot password 10 percobaan per IP dalam 15 menit, lewatnya dibalas 429.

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
- POST /api/pengajuan - ajukan barang, body: id_donasi (angka), alasan, nama_penerima, nomor_hp, alamat_lengkap, rt_rw, desa_kelurahan, kecamatan, kota_kabupaten, kode_pos (5 angka); barang harus tersedia, tidak bisa mengajukan barang sendiri, satu barang satu pengajuan per pengguna
- GET /api/pengajuan/saya - riwayat pengajuan milik sendiri, beserta nama dan foto barang
- GET /api/pengajuan/saya/:id - detail pengajuan milik sendiri
- GET /api/pengajuan/masuk - pengajuan untuk barang milik sendiri, beserta nama pemohon dan info barang
- GET /api/pengajuan/masuk/:id - detail pengajuan masuk
- PUT /api/pengajuan/:id/terima - pemilik menerima pengajuan, hanya saat pengajuan masih menunggu dan barang masih tersedia; pengajuan jadi disetujui dan barang jadi dalam_proses
- PUT /api/pengajuan/:id/tolak - pemilik menolak pengajuan, hanya saat pengajuan masih menunggu; barang tetap tersedia
- POST /api/chat/percakapan - mulai percakapan dengan pengguna lain, body: id_penerima (UUID); kalau sudah ada, balas percakapan yang lama
- GET /api/chat/percakapan - daftar percakapan milik sendiri, beserta lawan bicara dan pesan terakhir, urut pesan terbaru dulu
- GET /api/chat/percakapan/:id/pesan - riwayat pesan satu percakapan, terbaru dulu, query: page (minimal 1, default 1), limit (1-100, default 20)
- POST /api/chat/percakapan/:id/pesan - kirim pesan, body: isi_pesan (maks 1000 karakter); hanya peserta percakapan yang bisa membaca dan mengirim

Publik, tanpa autentikasi:
- POST /api/auth/forgot-password - minta tautan reset, body: email; selalu balas 200 yang sama, tidak membocorkan apakah email terdaftar; tautan berlaku 15 menit
- POST /api/auth/reset-password - reset password, body: token, password_baru (minimal 8 karakter, maksimal 72 byte); token salah atau kedaluwarsa balas 400

## Alur pengajuan dan chat

Pengajuan punya status menunggu, disetujui, atau ditolak. Barang yang pengajuannya diterima berubah dari tersedia menjadi dalam_proses, jadi tidak bisa diajukan pengguna lain dan tidak bisa diubah atau dihapus sampai selesai. Pengajuan lain yang masih menunggu untuk barang yang sama tidak bisa diterima lagi. Tidak ada persetujuan admin, keputusan langsung dari pemilik barang.

Chat antar pengguna, satu pasangan pengguna hanya punya satu percakapan. Pesan diambil dengan polling biasa lewat GET riwayat pesan, tidak ada WebSocket. Percakapan hanya bisa dibuka oleh dua pengguna yang terlibat.

FAQ dan Bantuan bersifat statis dan disimpan langsung di frontend, tidak ada endpoint khusus.

## Migrasi baru

Migrasi 04, 05, dan 06 di `backend/supabase/migrations/` harus dijalankan di Supabase sebelum dipakai live: 04 menambah kolom alasan dan alamat ke pengajuan_donasi, 05 membuat tabel token_reset_password, 06 membuat tabel percakapan dan pesan. Bucket donasi di Supabase Storage juga harus dibuat supaya upload gambar US-07 bisa jalan.

## Seeder

Isi data awal kategori:

```bash
npm run seed
```

Seeder bisa dijalankan ulang, kategori tidak dobel.
