-- ============================================
-- QUERY SQL UNTUK MEMAHAMI RELASI DATABASE
-- Sistem Informasi PKL
-- ============================================

-- ============================================
-- 1. RELASI USER DENGAN PROFILE
-- ============================================

-- Ambil semua siswa dengan profil lengkap
SELECT 
    u.id,
    u.name,
    u.email,
    u.role,
    sp.nama_lengkap,
    sp.nis,
    sp.jurusan,
    sp.kelas,
    sp.skills,
    sp.minat,
    sp.tools_dikuasai,
    sp.pengalaman
FROM users u
LEFT JOIN siswa_profiles sp ON u.id = sp.user_id
WHERE u.role = 'siswa';

-- Ambil semua DUDI dengan profil lengkap
SELECT 
    u.id,
    u.name,
    u.email,
    u.role,
    dp.nama_perusahaan,
    dp.bidang_kerja,
    dp.bidang_pekerjaan,
    dp.tools,
    dp.kriteria_jurusan,
    dp.kriteria_skill,
    dp.status_verifikasi
FROM users u
LEFT JOIN dudi_profiles dp ON u.id = dp.user_id
WHERE u.role = 'dudi';

-- ============================================
-- 2. RELASI LOWONGAN DENGAN DUDI
-- ============================================

-- Ambil semua lowongan dengan informasi DUDI
SELECT 
    l.id,
    l.posisi,
    l.deskripsi,
    l.jurusan_dibutuhkan,
    l.skill_dibutuhkan,
    l.kuota,
    l.status,
    u.name AS nama_dudi,
    dp.nama_perusahaan,
    dp.bidang_kerja,
    dp.tools AS tools_dudi
FROM lowongan_pkl l
INNER JOIN users u ON l.dudi_id = u.id
LEFT JOIN dudi_profiles dp ON u.id = dp.user_id
WHERE l.status = 'aktif'
ORDER BY l.id DESC;

-- ============================================
-- 3. RELASI PENGAJUAN DENGAN SISWA DAN LOWONGAN
-- ============================================

-- Ambil semua pengajuan dengan detail lengkap
SELECT 
    p.id,
    p.status,
    p.tanggal_pengajuan,
    p.tanggal_diterima,
    u_siswa.name AS nama_siswa,
    u_siswa.email AS email_siswa,
    sp.jurusan AS jurusan_siswa,
    l.posisi AS posisi_lowongan,
    u_dudi.name AS nama_dudi,
    dp.nama_perusahaan
FROM pengajuan_pkl p
INNER JOIN users u_siswa ON p.siswa_id = u_siswa.id
INNER JOIN siswa_profiles sp ON u_siswa.id = sp.user_id
INNER JOIN lowongan_pkl l ON p.lowongan_id = l.id
INNER JOIN users u_dudi ON l.dudi_id = u_dudi.id
LEFT JOIN dudi_profiles dp ON u_dudi.id = dp.user_id
ORDER BY p.tanggal_pengajuan DESC;

-- Statistik pengajuan per siswa
SELECT 
    u_siswa.id,
    u_siswa.name,
    sp.jurusan,
    COUNT(p.id) AS total_pengajuan,
    SUM(CASE WHEN p.status = 'diterima' THEN 1 ELSE 0 END) AS diterima,
    SUM(CASE WHEN p.status = 'pending' THEN 1 ELSE 0 END) AS pending,
    SUM(CASE WHEN p.status = 'ditolak' THEN 1 ELSE 0 END) AS ditolak
FROM users u_siswa
INNER JOIN siswa_profiles sp ON u_siswa.id = sp.user_id
LEFT JOIN pengajuan_pkl p ON u_siswa.id = p.siswa_id
WHERE u_siswa.role = 'siswa'
GROUP BY u_siswa.id, u_siswa.name, sp.jurusan;

-- ============================================
-- 4. RELASI FEEDBACK
-- ============================================

-- Ambil semua feedback dengan detail
SELECT 
    f.id,
    f.rating,
    f.komentar,
    u_from.name AS dari,
    u_to.name AS kepada,
    p.status AS status_pengajuan,
    l.posisi AS posisi_lowongan
FROM feedback f
INNER JOIN users u_from ON f.from_user_id = u_from.id
INNER JOIN users u_to ON f.to_user_id = u_to.id
INNER JOIN pengajuan_pkl p ON f.pengajuan_id = p.id
INNER JOIN lowongan_pkl l ON p.lowongan_id = l.id
ORDER BY f.id DESC;

-- ============================================
-- 5. QUERY UNTUK ALGORITMA CBF
-- ============================================

-- Contoh: Cari lowongan yang cocok untuk siswa tertentu
-- (Ini adalah contoh manual, di aplikasi dilakukan di PHP)

-- Step 1: Ambil profil siswa
SELECT * FROM siswa_profiles WHERE user_id = 1;

-- Step 2: Ambil semua lowongan aktif dengan DUDI profile
SELECT 
    l.*,
    dp.tools AS tools_dudi,
    dp.bidang_pekerjaan
FROM lowongan_pkl l
INNER JOIN users u ON l.dudi_id = u.id
LEFT JOIN dudi_profiles dp ON u.id = dp.user_id
WHERE l.status = 'aktif';

-- Step 3: Hitung skor (dilakukan di PHP dengan algoritma CBF)
-- - Cocok jurusan: +50
-- - Cocok skill: +10 per skill
-- - Cocok minat: +20
-- - Cocok tools: +15 per tool
-- - Cocok bidang: +25
-- - Bonus pengalaman: +10

-- ============================================
-- 6. STATISTIK UNTUK ADMIN
-- ============================================

-- Total user per role
SELECT 
    role,
    COUNT(*) AS total
FROM users
GROUP BY role;

-- Statistik pengajuan per status
SELECT 
    status,
    COUNT(*) AS total
FROM pengajuan_pkl
GROUP BY status;

-- Statistik lowongan per status
SELECT 
    status,
    COUNT(*) AS total
FROM lowongan_pkl
GROUP BY status;

-- Statistik siswa per jurusan
SELECT 
    jurusan,
    COUNT(*) AS total
FROM siswa_profiles
GROUP BY jurusan
ORDER BY total DESC;

-- Statistik pengajuan per bulan (6 bulan terakhir)
SELECT 
    DATE_FORMAT(created_at, '%Y-%m') AS bulan,
    COUNT(*) AS total
FROM pengajuan_pkl
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
GROUP BY bulan
ORDER BY bulan;

-- DUDI terverifikasi vs belum terverifikasi
SELECT 
    CASE 
        WHEN status_verifikasi = 'verified' THEN 'Terverifikasi'
        ELSE 'Belum Terverifikasi'
    END AS status,
    COUNT(*) AS total
FROM dudi_profiles
GROUP BY status_verifikasi;

-- ============================================
-- 7. QUERY UNTUK EXPORT DATA
-- ============================================

-- Export data siswa untuk Excel
SELECT 
    sp.nis,
    sp.nama_lengkap AS nama,
    u.email,
    sp.jurusan,
    sp.kelas,
    sp.alamat,
    sp.no_telepon AS telepon
FROM users u
INNER JOIN siswa_profiles sp ON u.id = sp.user_id
WHERE u.role = 'siswa'
ORDER BY sp.jurusan, sp.nama_lengkap;

-- Export data DUDI untuk Excel
SELECT 
    dp.nama_perusahaan AS nama,
    u.email,
    dp.bidang_kerja AS jurusan,
    '' AS kelas,
    dp.alamat,
    dp.kontak AS telepon
FROM users u
INNER JOIN dudi_profiles dp ON u.id = dp.user_id
WHERE u.role = 'dudi'
ORDER BY dp.nama_perusahaan;

-- ============================================
-- 8. QUERY UNTUK VALIDASI
-- ============================================

-- Cek apakah siswa sudah mengajukan ke lowongan tertentu
SELECT COUNT(*) AS sudah_ajukan
FROM pengajuan_pkl
WHERE siswa_id = 1 AND lowongan_id = 1;

-- Cek kuota lowongan (berapa yang sudah diterima)
SELECT 
    l.id,
    l.kuota,
    COUNT(CASE WHEN p.status = 'diterima' THEN 1 END) AS sudah_terisi,
    (l.kuota - COUNT(CASE WHEN p.status = 'diterima' THEN 1 END)) AS sisa_kuota
FROM lowongan_pkl l
LEFT JOIN pengajuan_pkl p ON l.id = p.lowongan_id
GROUP BY l.id, l.kuota;

-- ============================================
-- 9. QUERY UNTUK DASHBOARD
-- ============================================

-- Dashboard Siswa: Statistik pengajuan
SELECT 
    status,
    COUNT(*) AS total
FROM pengajuan_pkl
WHERE siswa_id = 1
GROUP BY status;

-- Dashboard DUDI: Statistik pengajuan masuk
SELECT 
    p.status,
    COUNT(*) AS total
FROM pengajuan_pkl p
INNER JOIN lowongan_pkl l ON p.lowongan_id = l.id
WHERE l.dudi_id = 1
GROUP BY p.status;

-- Dashboard Admin: Overview
SELECT 
    (SELECT COUNT(*) FROM users WHERE role = 'siswa') AS total_siswa,
    (SELECT COUNT(*) FROM users WHERE role = 'dudi') AS total_dudi,
    (SELECT COUNT(*) FROM lowongan_pkl) AS total_lowongan,
    (SELECT COUNT(*) FROM pengajuan_pkl) AS total_pengajuan,
    (SELECT COUNT(*) FROM pengajuan_pkl WHERE status = 'diterima') AS pengajuan_diterima,
    (SELECT COUNT(*) FROM pengajuan_pkl WHERE status = 'pending') AS pengajuan_pending,
    (SELECT COUNT(*) FROM pengajuan_pkl WHERE status = 'ditolak') AS pengajuan_ditolak,
    (SELECT COUNT(*) FROM dudi_profiles WHERE status_verifikasi = 'verified') AS dudi_terverifikasi,
    (SELECT COUNT(*) FROM dudi_profiles WHERE status_verifikasi = 'pending' OR status_verifikasi IS NULL) AS dudi_belum_verifikasi;

-- ============================================
-- 10. QUERY UNTUK PENCARIAN
-- ============================================

-- Pencarian lowongan berdasarkan jurusan
SELECT l.*, dp.nama_perusahaan
FROM lowongan_pkl l
INNER JOIN users u ON l.dudi_id = u.id
LEFT JOIN dudi_profiles dp ON u.id = dp.user_id
WHERE JSON_CONTAINS(l.jurusan_dibutuhkan, '"RPL"')
  AND l.status = 'aktif';

-- Pencarian lowongan berdasarkan skill
SELECT l.*, dp.nama_perusahaan
FROM lowongan_pkl l
INNER JOIN users u ON l.dudi_id = u.id
LEFT JOIN dudi_profiles dp ON u.id = dp.user_id
WHERE JSON_CONTAINS(l.skill_dibutuhkan, '"PHP"')
  AND l.status = 'aktif';

-- ============================================
-- CATATAN PENTING
-- ============================================
-- 1. Field JSON di MySQL menggunakan JSON_CONTAINS untuk pencarian
-- 2. Relasi menggunakan INNER JOIN untuk data yang wajib ada
-- 3. Relasi menggunakan LEFT JOIN untuk data yang opsional
-- 4. Timestamps otomatis di-handle oleh Laravel Eloquent
-- 5. Foreign key constraint memastikan integritas data

