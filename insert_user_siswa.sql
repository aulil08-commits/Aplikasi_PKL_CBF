-- Script SQL untuk membuat user siswa
-- Password: siswa123 (sudah di-hash dengan bcrypt)

-- Hapus user jika sudah ada (optional)
-- DELETE FROM users WHERE email = 'siswa@pkl.com';

-- Insert user siswa baru
INSERT INTO users (name, email, password, role, created_at, updated_at)
VALUES (
    'Siswa PKL',
    'siswa@pkl.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- Password: "password"
    'siswa',
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE
    password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    updated_at = NOW();

-- Catatan: Hash di atas adalah untuk password "password"
-- Untuk password "siswa123", gunakan seeder atau tinker

