# Dokumentasi Algoritma dan Database - Sistem Informasi PKL

## 📋 Daftar Isi
1. [Algoritma Content-Based Filtering (CBF)](#algoritma-content-based-filtering-cbf)
2. [Cara Kerja Aplikasi](#cara-kerja-aplikasi)
3. [Relasi Database](#relasi-database)
4. [Flow Diagram](#flow-diagram)

---

## 🔍 Algoritma Content-Based Filtering (CBF)

### Deskripsi
Aplikasi menggunakan algoritma **Content-Based Filtering (CBF)** untuk merekomendasikan tempat PKL yang sesuai dengan profil siswa. Algoritma ini menganalisis karakteristik siswa (jurusan, skill, minat, tools, pengalaman) dan mencocokkannya dengan karakteristik lowongan PKL dan profil DUDI.

### Implementasi Algoritma

#### Lokasi: `app/Http/Controllers/SiswaController.php` - Method `listLowongan()`

#### Formula Perhitungan Skor:

```php
Skor Total = Σ (Bobot × Kecocokan)
Maksimal Skor = 100
```

#### Komponen Perhitungan:

1. **Kecocokan Jurusan** (Bobot: 50 poin)
   - **Kondisi**: Jurusan siswa sama dengan jurusan yang dibutuhkan lowongan
   - **Rumus**: 
     ```php
     if (in_array($siswaProfile->jurusan, $lowongan->jurusan_dibutuhkan)) {
         score += 50;
     }
     ```
   - **Alasan**: Jurusan adalah kriteria utama dalam penempatan PKL

2. **Kecocokan Skill** (Bobot: 10 poin per skill)
   - **Kondisi**: Skill siswa cocok dengan skill yang dibutuhkan lowongan
   - **Rumus**:
     ```php
     matchSkill = count(array_intersect($skillSiswa, $skillLow));
     score += (matchSkill * 10);
     ```
   - **Alasan**: Semakin banyak skill yang cocok, semakin tinggi skor

3. **Kecocokan Minat terhadap Posisi** (Bobot: 20 poin)
   - **Kondisi**: Minat siswa terdapat dalam nama posisi lowongan
   - **Rumus**:
     ```php
     foreach ($minatSiswa as $minat) {
         if (stripos($lowongan->posisi, $minat) !== false) {
             score += 20;
             break; // hanya hitung sekali
         }
     }
     ```
   - **Alasan**: Minat siswa terhadap posisi menunjukkan kesesuaian

4. **Kecocokan Tools** (Bobot: 15 poin per tool)
   - **Kondisi**: Tools yang dikuasai siswa cocok dengan tools yang digunakan DUDI
   - **Rumus**:
     ```php
     matchTools = count(array_intersect($toolsSiswa, $toolsDudi));
     score += (matchTools * 15);
     ```
   - **Alasan**: Kecocokan tools memudahkan adaptasi siswa di DUDI

5. **Kecocokan Bidang Pekerjaan** (Bobot: 25 poin)
   - **Kondisi**: Bidang pekerjaan DUDI terdapat dalam pengalaman siswa
   - **Rumus**:
     ```php
     if (stripos($pengalamanSiswa, $bidangDudi) !== false) {
         score += 25;
     }
     ```
   - **Alasan**: Pengalaman di bidang yang sama meningkatkan kesesuaian

6. **Bonus Pengalaman** (Bobot: 10 poin)
   - **Kondisi**: Siswa memiliki pengalaman (tidak kosong)
   - **Rumus**:
     ```php
     if (!empty($siswaProfile->pengalaman)) {
         score += 10;
     }
     ```
   - **Alasan**: Siswa dengan pengalaman lebih siap untuk PKL

### Contoh Perhitungan:

**Profil Siswa:**
- Jurusan: RPL
- Skills: [PHP, Laravel, JavaScript]
- Minat: [Web Development]
- Tools: [VS Code, Git, XAMPP]
- Pengalaman: "Saya pernah membuat aplikasi web menggunakan PHP dan Laravel"

**Lowongan PKL:**
- Jurusan Dibutuhkan: [RPL, TKJ]
- Skill Dibutuhkan: [PHP, Laravel, MySQL]
- Posisi: "Web Developer"
- DUDI Tools: [VS Code, Git, MySQL Workbench]
- Bidang Pekerjaan: "Teknologi Informasi"

**Perhitungan Skor:**
1. Jurusan cocok (RPL ada di [RPL, TKJ]) → +50
2. Skill cocok: PHP, Laravel (2 skill) → +20 (2 × 10)
3. Minat "Web Development" ada di posisi "Web Developer" → +20
4. Tools cocok: VS Code, Git (2 tools) → +30 (2 × 15)
5. Bidang "Teknologi Informasi" ada di pengalaman → +25
6. Ada pengalaman → +10
7. **Total Skor: 155 → Dibatasi menjadi 100**

### Urutan Rekomendasi:
Lowongan diurutkan berdasarkan skor tertinggi ke terendah menggunakan `usort()`.

---

## ⚙️ Cara Kerja Aplikasi

### 1. Sistem Autentikasi

#### Flow Login:
```
User Input (Email + Password + Role)
    ↓
Validasi Input
    ↓
Cari User di Database (by email)
    ↓
Check Password (Hash::check)
    ↓
Check Role (sesuai dengan input)
    ↓
Auth::login($user)
    ↓
Redirect berdasarkan Role:
    - siswa → /dashboard
    - admin → /admin/dashboard
    - dudi → /dudi/dashboard
```

#### Middleware:
- **auth**: Memastikan user sudah login
- **role:siswa|admin|dudi**: Memastikan user memiliki role yang sesuai

### 2. Role Siswa

#### Fitur Utama:
1. **Dashboard Siswa**
   - Menampilkan statistik pengajuan (diterima, pending, ditolak)
   - Quick actions ke fitur utama

2. **Profil Siswa**
   - Input/Edit: Nama, NIS, Jurusan, Kelas, Alamat, Telepon
   - Skills (checkbox): PHP, Laravel, JavaScript, MySQL, dll
   - Minat (checkbox): Web Development, Mobile App, Design, dll
   - Tools (checkbox): VS Code, Git, Postman, dll
   - Pengalaman (textarea): Deskripsi bebas
   - Lokasi: Lokasi yang diketahui untuk mencari DUDI

3. **Lowongan & Rekomendasi (CBF)**
   - Menampilkan semua lowongan aktif
   - Filter: Jurusan, Status
   - Algoritma CBF menghitung skor untuk setiap lowongan
   - Badge rekomendasi berdasarkan skor:
     - Skor ≥ 60: "Rekomendasi Tinggi"
     - Skor ≥ 30: "Cukup Cocok"
     - Skor < 30: Tanpa badge

4. **Detail Lowongan**
   - Informasi lengkap lowongan
   - Form pengajuan PKL (jika belum pernah mengajukan)

5. **Riwayat PKL**
   - Daftar semua pengajuan siswa
   - Status: pending, diterima, ditolak
   - Form feedback untuk DUDI

### 3. Role DUDI

#### Fitur Utama:
1. **Dashboard DUDI**
   - Statistik pengajuan masuk
   - Quick actions

2. **Profil DUDI**
   - Input/Edit: Nama Perusahaan, Bidang Kerja (select), Alamat, Kontak
   - Bidang Pekerjaan (select): Teknologi Informasi, Manufaktur, dll
   - Tools (checkbox): Tools yang digunakan di perusahaan
   - Kriteria Jurusan (checkbox): Jurusan yang dibutuhkan
   - Kriteria Skill (checkbox): Skill yang dibutuhkan
   - Kriteria Tambahan (textarea)
   - Logo upload
   - Google Maps link

3. **Pengajuan PKL**
   - Daftar pengajuan dari siswa
   - Aksi: Terima / Tolak
   - Form feedback untuk siswa

4. **Riwayat PKL**
   - Daftar siswa yang diterima
   - Form feedback

### 4. Role Admin

#### Fitur Utama:
1. **Dashboard Admin**
   - Statistik lengkap: Siswa, DUDI, Lowongan, Pengajuan
   - Quick actions

2. **Manajemen User**
   - CRUD User (Siswa, DUDI, Admin)
   - Import Excel/CSV masal
   - Export CSV dengan password
   - Generate Kartu Login (PDF-ready)

3. **Manajemen Jurusan**
   - CRUD Jurusan
   - Status aktif/nonaktif

4. **Verifikasi DUDI**
   - Daftar DUDI yang belum terverifikasi
   - Approve DUDI

5. **Manajemen Lowongan**
   - CRUD Lowongan PKL
   - Assign ke DUDI

6. **Statistik & Laporan**
   - Grafik statistik PKL
   - Export PDF untuk surat

### 5. Flow Pengajuan PKL

```
Siswa melihat Lowongan
    ↓
Klik "Lihat Detail"
    ↓
Isi Form Pengajuan (opsional: catatan)
    ↓
Submit Pengajuan
    ↓
Status: "pending"
    ↓
DUDI melihat Pengajuan
    ↓
DUDI: Terima / Tolak
    ↓
Status: "diterima" / "ditolak"
    ↓
Siswa melihat Status di Riwayat
    ↓
Feedback (opsional)
```

---

## 🗄️ Relasi Database

### Entity Relationship Diagram (ERD)

```
┌─────────────┐
│    users    │
│─────────────│
│ id (PK)     │
│ name        │
│ email       │
│ password    │
│ role        │
└──────┬──────┘
       │
       ├─────────────────┬──────────────────┐
       │                 │                  │
       │ 1:1             │ 1:1              │ 1:N
       │                 │                  │
┌──────▼──────┐   ┌──────▼──────┐   ┌──────▼──────────┐
│siswa_profiles│   │dudi_profiles│   │  lowongan_pkl   │
│──────────────│   │─────────────│   │─────────────────│
│ user_id (PK) │   │ user_id (PK)│   │ id (PK)         │
│ nama_lengkap │   │ nama_perusa │   │ dudi_id (FK)    │
│ nis          │   │ bidang_kerja│   │ posisi          │
│ jurusan      │   │ bidang_peker│   │ deskripsi       │
│ kelas        │   │ alamat      │   │ jurusan_dibutuh │
│ alamat       │   │ kontak      │   │ skill_dibutuh   │
│ no_telepon   │   │ tools (JSON)│   │ kuota           │
│ skills (JSON)│   │ kriteria_jur│   │ status          │
│ minat (JSON) │   │ kriteria_ski│   └──────┬──────────┘
│ tools_dikuas │   │ status_verif│          │
│ pengalaman   │   │ logo        │          │ 1:N
│ lokasi       │   │ google_maps │          │
└──────────────┘   └─────────────┘          │
                                            │
                                    ┌───────▼──────────┐
                                    │ pengajuan_pkl    │
                                    │──────────────────│
                                    │ id (PK)          │
                                    │ siswa_id (FK)    │
                                    │ lowongan_id (FK) │
                                    │ status           │
                                    │ tanggal_pengajuan│
                                    │ tanggal_diterima │
                                    │ catatan_siswa    │
                                    │ catatan_dudi     │
                                    └───────┬──────────┘
                                            │
                                            │ 1:N
                                    ┌───────▼──────────┐
                                    │    feedback      │
                                    │──────────────────│
                                    │ id (PK)          │
                                    │ pengajuan_id(FK) │
                                    │ from_user_id(FK) │
                                    │ to_user_id (FK)  │
                                    │ rating           │
                                    │ komentar         │
                                    └──────────────────┘
```

### Detail Relasi

#### 1. **users** (Tabel Utama)
```sql
users
├── id (PK, Auto Increment)
├── name
├── email (Unique)
├── password (Hashed)
├── role (enum: 'siswa', 'dudi', 'admin')
└── timestamps
```

**Relasi:**
- `hasOne` → `siswa_profiles` (jika role = 'siswa')
- `hasOne` → `dudi_profiles` (jika role = 'dudi')
- `hasMany` → `lowongan_pkl` (jika role = 'dudi', via dudi_id)
- `hasMany` → `pengajuan_pkl` (jika role = 'siswa', via siswa_id)

#### 2. **siswa_profiles**
```sql
siswa_profiles
├── user_id (PK, FK → users.id)
├── nama_lengkap
├── nis (Unique, Nullable)
├── jurusan
├── kelas
├── alamat (Text)
├── no_telepon
├── skills (JSON Array)
├── minat (JSON Array)
├── tools_dikuasai (JSON Array)
├── pengalaman (Text)
├── lokasi
└── foto_profil
```

**Relasi:**
- `belongsTo` → `users` (user_id)
- `hasMany` → `pengajuan_pkl` (via siswa_id = user_id)

#### 3. **dudi_profiles**
```sql
dudi_profiles
├── user_id (PK, FK → users.id)
├── nama_perusahaan
├── bidang_kerja
├── bidang_pekerjaan
├── alamat (Text)
├── kontak
├── deskripsi (Text)
├── kriteria_jurusan (JSON Array)
├── kriteria_skill (JSON Array)
├── tools (JSON Array)
├── kriteria_tambahan (Text)
├── lokasi_dudi
├── status_verifikasi (enum: 'pending', 'verified', 'rejected')
├── verified_at (Timestamp, Nullable)
├── logo
└── google_maps
```

**Relasi:**
- `belongsTo` → `users` (user_id)

#### 4. **lowongan_pkl**
```sql
lowongan_pkl
├── id (PK, Auto Increment)
├── dudi_id (FK → users.id)
├── posisi
├── deskripsi (Text)
├── jurusan_dibutuhkan (JSON Array)
├── skill_dibutuhkan (JSON Array)
├── kuota
├── status (enum: 'aktif', 'penuh', 'ditutup')
└── timestamps
```

**Relasi:**
- `belongsTo` → `users` (dudi_id, alias: dudi)
- `hasMany` → `pengajuan_pkl` (lowongan_id)

#### 5. **pengajuan_pkl**
```sql
pengajuan_pkl
├── id (PK, Auto Increment)
├── siswa_id (FK → users.id)
├── lowongan_id (FK → lowongan_pkl.id)
├── status (enum: 'pending', 'diterima', 'ditolak')
├── tanggal_pengajuan
├── tanggal_diterima (Nullable)
├── catatan_siswa (Text, Nullable)
├── catatan_dudi (Text, Nullable)
└── timestamps
```

**Relasi:**
- `belongsTo` → `users` (siswa_id, alias: siswa)
- `belongsTo` → `lowongan_pkl` (lowongan_id, alias: lowongan)
- `belongsTo` → `siswa_profiles` (siswa_id = user_id)
- `hasMany` → `feedback` (pengajuan_id)

#### 6. **feedback**
```sql
feedback
├── id (PK, Auto Increment)
├── pengajuan_id (FK → pengajuan_pkl.id)
├── from_user_id (FK → users.id)
├── to_user_id (FK → users.id)
├── rating (Integer, 1-5)
└── komentar (Text, Nullable)
```

**Relasi:**
- `belongsTo` → `pengajuan_pkl` (pengajuan_id)
- `belongsTo` → `users` (from_user_id, alias: fromUser)
- `belongsTo` → `users` (to_user_id, alias: toUser)

#### 7. **jurusan** (Tabel Master)
```sql
jurusan
├── id (PK, Auto Increment)
├── kode (Unique)
├── nama
├── deskripsi (Text, Nullable)
├── aktif (Boolean, Default: true)
└── timestamps
```

**Relasi:**
- Tidak ada relasi langsung, digunakan sebagai referensi

### Constraint dan Index

1. **Foreign Key Constraints:**
   - `siswa_profiles.user_id` → `users.id` (ON DELETE CASCADE)
   - `dudi_profiles.user_id` → `users.id` (ON DELETE CASCADE)
   - `lowongan_pkl.dudi_id` → `users.id` (ON DELETE CASCADE)
   - `pengajuan_pkl.siswa_id` → `users.id`
   - `pengajuan_pkl.lowongan_id` → `lowongan_pkl.id`
   - `feedback.pengajuan_id` → `pengajuan_pkl.id`
   - `feedback.from_user_id` → `users.id`
   - `feedback.to_user_id` → `users.id`

2. **Unique Constraints:**
   - `users.email` (Unique)
   - `siswa_profiles.nis` (Unique, Nullable)
   - `jurusan.kode` (Unique)

3. **JSON Fields:**
   - `siswa_profiles.skills` → Array of strings
   - `siswa_profiles.minat` → Array of strings
   - `siswa_profiles.tools_dikuasai` → Array of strings
   - `dudi_profiles.kriteria_jurusan` → Array of strings
   - `dudi_profiles.kriteria_skill` → Array of strings
   - `dudi_profiles.tools` → Array of strings
   - `lowongan_pkl.jurusan_dibutuhkan` → Array of strings
   - `lowongan_pkl.skill_dibutuhkan` → Array of strings

---

## 📊 Flow Diagram

### Flow Rekomendasi CBF

```
┌─────────────────┐
│  Siswa Login    │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ Akses Lowongan  │
└────────┬────────┘
         │
         ▼
┌─────────────────────────┐
│ Ambil Profil Siswa      │
│ - Jurusan               │
│ - Skills                │
│ - Minat                 │
│ - Tools                 │
│ - Pengalaman            │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Ambil Semua Lowongan    │
│ Aktif + DUDI Profile    │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Loop Setiap Lowongan    │
│                         │
│ Hitung Skor CBF:        │
│ 1. Cocok Jurusan?       │
│    → +50                │
│ 2. Cocok Skill?         │
│    → +10 per skill      │
│ 3. Cocok Minat?         │
│    → +20                │
│ 4. Cocok Tools?         │
│    → +15 per tool       │
│ 5. Cocok Bidang?        │
│    → +25                │
│ 6. Ada Pengalaman?      │
│    → +10                │
│                         │
│ Total = Min(score, 100) │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Urutkan by Skor         │
│ (Tertinggi → Terendah)  │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Tampilkan dengan Badge  │
│ Rekomendasi             │
└─────────────────────────┘
```

### Flow Import Excel

```
┌─────────────────┐
│ Admin Upload    │
│ File Excel/CSV  │
└────────┬────────┘
         │
         ▼
┌─────────────────────────┐
│ Parse File              │
│ (CSV/Excel)             │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Loop Setiap Baris       │
│                         │
│ Extract Data:           │
│ - nis/nama              │
│ - nama                  │
│ - email                 │
│ - jurusan               │
│ - kelas                 │
│ - alamat                │
│ - telepon               │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Generate Password        │
│ (Hash: password123)     │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Create/Update User       │
│ (role: siswa/dudi)      │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Create/Update Profile   │
│ (SiswaProfile/          │
│  DudiProfile)           │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Simpan Data Kartu Login  │
│ (Session)               │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│ Redirect + Tampilkan     │
│ Tombol Generate Kartu   │
└─────────────────────────┘
```

---

## 🔧 Teknologi yang Digunakan

1. **Framework**: Laravel 9.x
2. **Database**: MySQL/MariaDB
3. **Authentication**: Laravel Auth (Hash::check)
4. **PDF Generation**: DomPDF (barryvdh/laravel-dompdf)
5. **Frontend**: Bootstrap 5, Chart.js
6. **Algoritma**: Content-Based Filtering (CBF)

---

## 📝 Catatan Penting

1. **Password Hashing**: Semua password di-hash menggunakan `Hash::make()` dan dicek dengan `Hash::check()`
2. **JSON Fields**: Field array disimpan sebagai JSON di database, di-cast otomatis oleh Eloquent
3. **Cascade Delete**: Jika user dihapus, profile terkait juga terhapus (ON DELETE CASCADE)
4. **Timestamps**: Semua tabel menggunakan `created_at` dan `updated_at` kecuali `siswa_profiles` dan `feedback`
5. **Soft Delete**: Tidak digunakan, semua delete bersifat permanen

---

**Dokumentasi ini dibuat untuk memudahkan pemahaman tentang algoritma, cara kerja, dan struktur database aplikasi Sistem Informasi PKL.**

