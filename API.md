# Dokumentasi REST API - Sistem Perpustakaan Digital Kampus

### Status Code yang Dipakai

| Kode | Arti | Contoh Kasus |
|---|---|---|
| 200 | OK | Berhasil membaca, memperbarui, atau menghapus |
| 201 | Created | Berhasil membuat buku atau peminjaman baru |
| 404 | Not Found | ID yang diminta tidak ada |
| 422 | Unprocessable Content | Validasi gagal (field kosong atau format salah) |

---

## Ringkasan Endpoint

| No | Method | URL | Body | Contoh Response |
|---|---|---|---|---|
| 1 | GET | `/api/books` | - | 200 - Menampilkan semua buku |
| 2 | GET | `/api/books/{id}` | - | 200 - Menampilkan buku tertentu |
| 3 | POST | `/api/books` | JSON di bawah | 201 - Berhasil menambahkan buku baru |
| 4 | POST | `/api/books` | Body kosong | 422 - gagal menambahkan buku karena kosong bodynya |
| 5 | PUT | `/api/books/{id}` | JSON di bawah | 200 - Berhasil untuk merubah informasi buku |
| 6 | DELETE | `/api/books/{id}` | - | 200 - Berhasil menghapus buku |
| 7 | GET | `/api/books/999` | - | 404 - buku tidak ditemukan |
| 8 | GET | `/api/members` | - | 200 - Menampilkan semua member |
| 9 | GET | `/api/members/{id}` | - | 200 - Menampilkan member tertentu |
| 10 | GET | `/api/loans` | - | 200 - Menampilkan semua loans |
| 11 | POST | `/api/loans` | JSON di bawah | 200 - Menambahkan Loans  |
| 12 | PUT | `/api/loans/{id}/kembalikan` | - | 200 - Mengembalikan loans |
| 13 | GET | `/api/stats` | - | 200 - Menampilkan total buku, total anggota, peminjam aktif |

---

## 3 Isi body

{
    "judul": "Pemrograman Laravel 12",
    "penulis": "Budi Santoso",
    "penerbit": "Informatika",
    "tahun_terbit": 2024,
    "isbn": "9781234567890",
    "stok": 5,
    "category_id": 5
}

---

## 4 Isi body

{
    "judul": "Pemrograman Laravel",
    "penulis": "Budi Santoso",
    "penerbit": "Informatika",
    "tahun_terbit": 2024,
    "isbn": "9781234567890",
    "stok": 5,
    "category_id": 5
}

---

## 10 Isi body

{
    "member_id": 4,
    "user_id": 4,
    "tanggal_pinjam": "2026-11-04",
    "tanggal_kembali": "2026-11-11",
    "book_ids": [4]
}

---