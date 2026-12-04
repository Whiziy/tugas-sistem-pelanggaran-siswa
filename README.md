# Sistem Pelanggaran Siswa

Aplikasi untuk mencatat, memantau, dan merekap pelanggaran siswa beserta akumulasi poinnya.

Sistem memiliki tiga hak akses: **Siswa**, **Guru**, dan **Admin (Kesiswaan/BK)**.

## Daftar Isi

- [Hak Akses (Role)](#hak-akses-role)
- [Alur Logika Sistem](#alur-logika-sistem)
- [Contoh Bobot Poin Pelanggaran](#contoh-bobot-poin-pelanggaran)
- [Kebutuhan Database](#kebutuhan-database)

---

## Hak Akses (Role)

### 1. Siswa
- Login
- Melihat total poin pribadi
- Melihat riwayat detail pelanggaran (jenis, tanggal, guru pelapor)

### 2. Guru
- Login
- Mencari data siswa
- Menginput pelanggaran baru
- Melihat riwayat pelanggaran yang pernah dilaporkan

### 3. Admin (Kesiswaan/BK)
- CRUD data master (Siswa, Guru, Kelas, Kategori Pelanggaran)
- Mengedit/menghapus data yang salah input
- Mencetak laporan rekapitulasi poin seluruh siswa

---

## Alur Logika Sistem

### 1. Login
1. User login menggunakan **username** dan **password**.
2. Sistem memvalidasi **role** dari tabel `users`.
3. User diarahkan ke dashboard sesuai hak akses (Admin, Guru, atau Siswa).

### 2. Guru (Input Pelanggaran)
1. Login ke aplikasi.
2. Masuk ke menu **Input Pelanggaran**.
3. Cari siswa (berdasarkan nama atau kelas).
4. Pilih jenis pelanggaran (sistem otomatis menampilkan poin sesuai kategori yang dipilih).
5. Isi tanggal dan keterangan tambahan (opsional).
6. Klik **Simpan**.
7. Sistem menambahkan data ke tabel `pelanggaran` dan mengakumulasi poin siswa.

### 3. Admin (Manajemen Data & Kategori)
1. Login ke aplikasi.
2. **CRUD** data Siswa, Guru, Kelas, dan Kategori Pelanggaran.
3. **Kelola Kategori**: menentukan daftar pelanggaran dan bobot poinnya.
4. **Monitoring Global**: melihat daftar siswa dengan total poin tertinggi.
5. **Cetak Laporan**: mencetak riwayat pelanggaran per siswa atau per kelas.

### 4. Siswa (Lihat Poin Pribadi)
1. Login ke aplikasi.
2. Melihat **total poin** yang dimiliki saat ini.
3. Melihat **riwayat pelanggaran**: apa saja kesalahan yang pernah tercatat, kapan, dan guru yang menginput.

---

## Contoh Bobot Poin Pelanggaran

| Jenis Pelanggaran                | Poin |
|----------------------------------|------|
| Rambut panjang (siswa laki-laki) | 10   |
| Atribut tidak lengkap            | 10   |
| Terlambat                        | 10   |
| Berkelahi                        | 30   |
| Merokok                          | 50   |

---

## Kebutuhan Database

### Relasi Antar Tabel

```
users 1 ── 1 siswa        kelas 1 ── N siswa
users 1 ── 1 guru         siswa 1 ── N pelanggaran
                          guru  1 ── N pelanggaran
                          kategori_pelanggaran 1 ── N pelanggaran
```

### 1. Tabel `users`
| Field     | Tipe       | Keterangan              |
|-----------|------------|-------------------------|
| id_user   | INT (PK)   | ID unik user            |
| username  | VARCHAR    | Username login          |
| password  | VARCHAR    | Password (hashed)       |
| role      | ENUM       | `admin`, `guru`, `siswa`|

### 2. Tabel `kelas`
| Field      | Tipe     | Keterangan                    |
|------------|----------|-------------------------------|
| id_kelas   | INT (PK) | ID kelas                      |
| nama_kelas | VARCHAR  | Contoh: X RPL 1, XII TKJ 2    |

### 3. Tabel `siswa`
| Field    | Tipe     | Keterangan                |
|----------|----------|---------------------------|
| id_siswa | INT (PK) | ID siswa                  |
| nama     | VARCHAR  | Nama lengkap siswa        |
| nis      | VARCHAR  | Nomor Induk Siswa         |
| id_kelas | INT (FK) | Relasi ke tabel `kelas`   |
| id_user  | INT (FK) | Relasi ke tabel `users`   |

### 4. Tabel `guru`
| Field   | Tipe     | Keterangan              |
|---------|----------|-------------------------|
| id_guru | INT (PK) | ID guru                 |
| nama    | VARCHAR  | Nama lengkap guru       |
| id_user | INT (FK) | Relasi ke tabel `users` |

### 5. Tabel `kategori_pelanggaran` (Master)
| Field            | Tipe     | Keterangan                                   |
|------------------|----------|----------------------------------------------|
| id_kategori      | INT (PK) | ID unik kategori                             |
| nama_pelanggaran | VARCHAR  | Contoh: Berkelahi, Atribut Tidak Lengkap     |
| point            | INT      | Bobot poin (misal: 10, 25, 75)               |

### 6. Tabel `pelanggaran` (Transaksi/Log)
| Field          | Tipe     | Keterangan                          |
|----------------|----------|-------------------------------------|
| id_pelanggaran | INT (PK) | ID unik transaksi                   |
| id_siswa       | INT (FK) | Siswa yang melanggar                |
| id_kategori    | INT (FK) | Jenis pelanggaran yang dilakukan    |
| id_guru        | INT (FK) | Guru yang melaporkan                |
| tanggal        | DATE     | Tanggal kejadian                    |
| keterangan     | TEXT     | Detail kejadian (opsional)          |