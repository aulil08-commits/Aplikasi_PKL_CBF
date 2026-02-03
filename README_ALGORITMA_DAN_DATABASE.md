# 📚 Ringkasan Algoritma dan Database - Sistem Informasi PKL

## 🎯 Quick Overview

### Algoritma Utama: **Content-Based Filtering (CBF)**

Aplikasi menggunakan algoritma CBF untuk merekomendasikan tempat PKL berdasarkan:
- ✅ Kecocokan jurusan (50 poin)
- ✅ Kecocokan skill (10 poin per skill)
- ✅ Kecocokan minat (20 poin)
- ✅ Kecocokan tools (15 poin per tool)
- ✅ Kecocokan bidang pekerjaan (25 poin)
- ✅ Bonus pengalaman (10 poin)

**Skor Maksimal: 100**

---

## 🗄️ Struktur Database

### Tabel Utama:
1. **users** - Data pengguna (siswa, dudi, admin)
2. **siswa_profiles** - Profil lengkap siswa
3. **dudi_profiles** - Profil lengkap DUDI
4. **lowongan_pkl** - Lowongan PKL dari DUDI
5. **pengajuan_pkl** - Pengajuan siswa ke lowongan
6. **feedback** - Feedback antara siswa dan DUDI
7. **jurusan** - Master data jurusan

### Relasi Utama:
```
users (1:1) → siswa_profiles
users (1:1) → dudi_profiles
users (1:N) → lowongan_pkl (via dudi_id)
users (1:N) → pengajuan_pkl (via siswa_id)
lowongan_pkl (1:N) → pengajuan_pkl
pengajuan_pkl (1:N) → feedback
```

---

## 🔄 Cara Kerja Aplikasi

### 1. **Autentikasi**
- Login dengan email, password, dan role
- Middleware: `auth` dan `role:siswa|admin|dudi`
- Redirect otomatis berdasarkan role

### 2. **Rekomendasi CBF**
- Siswa akses menu "Lowongan"
- Sistem ambil profil siswa
- Sistem ambil semua lowongan aktif
- Hitung skor CBF untuk setiap lowongan
- Urutkan berdasarkan skor tertinggi
- Tampilkan dengan badge rekomendasi

### 3. **Pengajuan PKL**
- Siswa melihat detail lowongan
- Submit pengajuan (status: pending)
- DUDI review pengajuan
- DUDI terima/tolak
- Status update: diterima/ditolak

### 4. **Import Excel**
- Admin upload file Excel/CSV
- Parse file per baris
- Generate password otomatis
- Create user dan profile
- Generate kartu login

---

## 📖 Dokumentasi Lengkap

Untuk dokumentasi lengkap, lihat:
- **`DOKUMENTASI_ALGORITMA_DAN_DATABASE.md`** - Dokumentasi detail algoritma, cara kerja, dan relasi database
- **`DIAGRAM_ALUR_APLIKASI.md`** - Diagram alur aplikasi secara visual
- **`QUERY_SQL_RELASI_DATABASE.sql`** - Contoh query SQL untuk memahami relasi

---

## 🔑 Key Points

1. **Algoritma CBF** diimplementasikan di `SiswaController::listLowongan()`
2. **Relasi database** menggunakan Eloquent ORM Laravel
3. **JSON fields** untuk array data (skills, minat, tools, dll)
4. **Cascade delete** untuk menjaga integritas data
5. **Role-based access** dengan middleware custom

---

**Dokumentasi ini memberikan overview cepat. Untuk detail lengkap, baca file dokumentasi lainnya.**

