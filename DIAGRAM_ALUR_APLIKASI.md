# Diagram Alur Aplikasi - Sistem Informasi PKL

## 📊 Diagram Alur Utama

### 1. Alur Autentikasi dan Role-Based Access

```
┌──────────────┐
│   User       │
│  Mengakses   │
│   Aplikasi   │
└──────┬───────┘
       │
       ▼
┌─────────────────┐      ┌──────────────┐
│  Cek Session    │─────▶│ Sudah Login? │
└─────────────────┘      └──────┬───────┘
                                 │
                    ┌────────────┴────────────┐
                    │                         │
                   YES                       NO
                    │                         │
                    ▼                         ▼
         ┌──────────────────┐      ┌─────────────────┐
         │ Redirect ke      │      │  Halaman Login  │
         │ Dashboard sesuai │      └────────┬────────┘
         │ Role             │               │
         └──────────────────┘               │
                                             ▼
                                    ┌─────────────────┐
                                    │ Input: Email,   │
                                    │ Password, Role  │
                                    └────────┬────────┘
                                             │
                                             ▼
                                    ┌─────────────────┐
                                    │ Validasi &      │
                                    │ Autentikasi     │
                                    └────────┬────────┘
                                             │
                    ┌────────────────────────┼────────────────────────┐
                    │                        │                        │
                    ▼                        ▼                        ▼
            ┌──────────────┐        ┌──────────────┐        ┌──────────────┐
            │ Role: Siswa │        │ Role: Admin │        │ Role: DUDI   │
            └──────┬───────┘        └──────┬───────┘        └──────┬───────┘
                   │                       │                       │
                   ▼                       ▼                       ▼
         ┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
         │ Dashboard Siswa  │    │ Dashboard Admin │    │ Dashboard DUDI  │
         └─────────────────┘    └─────────────────┘    └─────────────────┘
```

### 2. Alur Rekomendasi CBF (Content-Based Filtering)

```
┌─────────────────────┐
│  Siswa Login        │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ Akses Menu Lowongan │
└──────────┬──────────┘
           │
           ▼
┌──────────────────────────────┐
│ Ambil Profil Siswa dari DB   │
│ - Jurusan                    │
│ - Skills (Array)             │
│ - Minat (Array)              │
│ - Tools Dikuasai (Array)     │
│ - Pengalaman (Text)          │
│ - Lokasi                     │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Query Lowongan Aktif         │
│ + Eager Load:                │
│   - dudi.dudiProfile         │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Loop Setiap Lowongan:        │
│                              │
│ FOR EACH lowongan:           │
│   score = 0                  │
│                              │
│   1. Check Jurusan Match     │
│      IF jurusan_siswa IN     │
│         jurusan_dibutuhkan:  │
│         score += 50          │
│                              │
│   2. Check Skill Match       │
│      match = intersect(      │
│        skills_siswa,         │
│        skill_dibutuhkan)     │
│      score += match * 10     │
│                              │
│   3. Check Minat Match       │
│      IF minat IN posisi:     │
│         score += 20          │
│                              │
│   4. Check Tools Match       │
│      match = intersect(      │
│        tools_siswa,          │
│        tools_dudi)           │
│      score += match * 15     │
│                              │
│   5. Check Bidang Pekerjaan  │
│      IF bidang_dudi IN       │
│         pengalaman_siswa:    │
│         score += 25          │
│                              │
│   6. Bonus Pengalaman        │
│      IF pengalaman != empty: │
│         score += 10          │
│                              │
│   7. Normalisasi            │
│      score = min(score, 100) │
│                              │
│   8. Assign Score           │
│      lowongan.score = score  │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Sort Lowongan by Score       │
│ (DESC - Tertinggi dulu)      │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Tampilkan dengan Badge:      │
│ - Score ≥ 60: "Rekomendasi   │
│   Tinggi" (Hijau)            │
│ - Score ≥ 30: "Cukup Cocok"  │
│   (Kuning)                   │
│ - Score < 30: Tanpa Badge    │
└──────────────────────────────┘
```

### 3. Alur Pengajuan PKL

```
┌─────────────────────┐
│  Siswa              │
│  Melihat Lowongan   │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ Klik "Lihat Detail" │
└──────────┬──────────┘
           │
           ▼
┌──────────────────────────────┐
│ Cek Status Lowongan:         │
│ - Aktif?                     │
│ - Sudah pernah mengajukan?   │
└──────────┬───────────────────┘
           │
    ┌──────┴──────┐
    │             │
   YES           NO
    │             │
    ▼             ▼
┌─────────┐  ┌─────────────────┐
│ Tampilkan│  │ Form Pengajuan  │
│ Alert   │  │ - Catatan (ops) │
│ "Sudah  │  │ - Button Submit │
│ Ajukan" │  └────────┬────────┘
└─────────┘           │
                      ▼
            ┌──────────────────┐
            │ Validasi Input   │
            └────────┬─────────┘
                     │
                     ▼
            ┌──────────────────┐
            │ Create Pengajuan  │
            │ Status: "pending" │
            └────────┬──────────┘
                     │
                     ▼
            ┌──────────────────┐
            │ Notifikasi DUDI  │
            │ (via Dashboard)  │
            └────────┬──────────┘
                     │
                     ▼
            ┌──────────────────┐
            │ DUDI Review       │
            │ Pengajuan        │
            └────────┬──────────┘
                     │
        ┌────────────┴────────────┐
        │                         │
        ▼                         ▼
┌──────────────┐        ┌──────────────┐
│ Terima       │        │ Tolak        │
│ Status:      │        │ Status:      │
│ "diterima"   │        │ "ditolak"    │
└──────┬───────┘        └──────┬───────┘
       │                       │
       ▼                       ▼
┌──────────────┐        ┌──────────────┐
│ Update Kuota │        │ Siswa Lihat  │
│ Lowongan     │        │ Status di    │
│              │        │ Riwayat      │
└──────────────┘        └──────────────┘
```

### 4. Alur Import Excel Masal

```
┌─────────────────────┐
│  Admin              │
│  Upload File Excel  │
└──────────┬──────────┘
           │
           ▼
┌──────────────────────────────┐
│ Validasi File:               │
│ - Format: CSV/XLSX/XLS       │
│ - Tipe: Siswa/DUDI           │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Parse File:                  │
│ - Baca baris per baris       │
│ - Skip header (baris 1)      │
│ - Extract data per kolom     │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Loop Setiap Baris Data:      │
│                              │
│ FOR EACH row:                │
│   Extract:                   │
│   - nis = row[0]             │
│   - nama = row[1]            │
│   - email = row[2]           │
│   - jurusan = row[3]         │
│   - kelas = row[4]           │
│   - alamat = row[5]          │
│   - telepon = row[6]         │
│                              │
│   Generate:                  │
│   - email (jika kosong)       │
│   - password = "password123"│
│   - hash_password            │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Create/Update User:           │
│ - Check email exists?         │
│   → Update jika ada           │
│   → Create jika baru          │
│ - Set role (siswa/dudi)       │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Create/Update Profile:       │
│                              │
│ IF type == 'siswa':          │
│   → SiswaProfile             │
│   - nis, nama, jurusan, etc  │
│                              │
│ IF type == 'dudi':           │
│   → DudiProfile              │
│   - nama_perusahaan, etc     │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Simpan Data Kartu Login:      │
│ - name                       │
│ - email                      │
│ - password (plain)           │
│ - nis                        │
│ - role                       │
│ → Simpan ke Session           │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Redirect + Tampilkan:         │
│ - Success message            │
│ - Tombol "Generate Kartu     │
│   Login"                      │
└──────────────────────────────┘
```

### 5. Alur Verifikasi DUDI

```
┌─────────────────────┐
│  DUDI Register/     │
│  Update Profile     │
└──────────┬──────────┘
           │
           ▼
┌──────────────────────────────┐
│ Status: "pending"            │
│ (Default)                    │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Admin Lihat di Menu          │
│ "Verifikasi DUDI"            │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Admin Review:                │
│ - Nama Perusahaan            │
│ - Bidang Kerja               │
│ - Alamat                     │
│ - Kontak                     │
│ - Kriteria                   │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Admin Klik "Approve"         │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ Update Status:               │
│ - status_verifikasi =        │
│   "verified"                 │
│ - verified_at = now()        │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│ DUDI Bisa:                   │
│ - Membuat Lowongan           │
│ - Menerima Pengajuan         │
└──────────────────────────────┘
```

---

## 🔄 Relasi Data Flow

### Flow Data dari User ke Lowongan

```
User (role: dudi)
    │
    ├───► DudiProfile
    │         │
    │         ├───► tools (JSON)
    │         ├───► bidang_pekerjaan
    │         └───► kriteria_jurusan (JSON)
    │
    └───► LowonganPkl
              │
              ├───► jurusan_dibutuhkan (JSON)
              ├───► skill_dibutuhkan (JSON)
              └───► posisi
                    │
                    │
User (role: siswa)
    │
    ├───► SiswaProfile
    │         │
    │         ├───► jurusan
    │         ├───► skills (JSON)
    │         ├───► minat (JSON)
    │         ├───► tools_dikuasai (JSON)
    │         ├───► pengalaman
    │         └───► lokasi
    │
    └───► PengajuanPkl
              │
              └───► LowonganPkl
                        │
                        └───► CBF Algorithm
                                  │
                                  └───► Score Calculation
```

---

## 📈 Statistik dan Laporan

### Flow Generate Statistik

```
Admin Akses Menu Statistik
    │
    ▼
Query Database:
    │
    ├───► Count Users (by role)
    ├───► Count Lowongan (by status)
    ├───► Count Pengajuan (by status)
    ├───► Count DUDI (by verifikasi)
    ├───► Group by Jurusan
    ├───► Group by Bulan (6 bulan)
    └───► Group by Status Lowongan
    │
    ▼
Pass Data ke View
    │
    ▼
Render Chart.js:
    │
    ├───► Pie Chart (Users)
    ├───► Doughnut Chart (Pengajuan)
    ├───► Bar Chart (Verifikasi)
    ├───► Bar Chart (Jurusan)
    ├───► Line Chart (Bulanan)
    └───► Pie Chart (Lowongan Status)
```

### Flow Export PDF

```
Admin Klik Export PDF
    │
    ▼
Pilih Tipe:
    │
    ├───► Pengajuan
    ├───► Siswa
    └───► DUDI
    │
    ▼
Query Data sesuai Tipe
    │
    ▼
Load View PDF Template
    │
    ▼
Generate PDF (DomPDF)
    │
    ▼
Download File PDF
```

---

**Diagram ini menjelaskan alur kerja aplikasi secara visual untuk memudahkan pemahaman.**

