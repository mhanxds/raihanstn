-- Buat database
CREATE DATABASE perpustakaan;
USE perpustakaan;

-- 1. USERS
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'petugas') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. CATEGORIES
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. BOOKS
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    judul VARCHAR(200) NOT NULL,
    penulis VARCHAR(100),
    penerbit VARCHAR(100),
    tahun_terbit YEAR,
    isbn VARCHAR(50),
    stok INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- 4. MEMBERS
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. LOANS
CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    user_id INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_jatuh_tempo DATE NOT NULL,
    tanggal_kembali DATE NULL,
    status ENUM('dipinjam', 'kembali') DEFAULT 'dipinjam',

    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES members(id) ON DELETE CASCADE
);

-- 6. LOAN_DETAILS
CREATE TABLE loan_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT NOT NULL,
    book_id INT NOT NULL,
    jumlah INT NOT NULL,

    FOREIGN KEY (loan_id) REFERENCES loans(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- SAMPLE DATA
-- Default Admin User (password: admin123)
INSERT INTO users (nama, username, email, password, role) VALUES 
('Admin Perpustakaan', 'admin', 'admin@perpus.local', '$2y$10$Mj0tc8/z15R8u84Z6BYwe.du5fs9AsP04UfwjurnI0oq2mWwyiJ12', 'admin');

-- Sample Categories
INSERT INTO categories (nama, deskripsi) VALUES 
('Fiksi', 'Buku-buku fiksi dan cerita'),
('Non-Fiksi', 'Buku-buku non-fiksi dan referensi'),
('Pelajaran', 'Buku-buku pelajaran sekolah'),
('Referensi', 'Buku-buku referensi umum'),
('Anak-Anak', 'Buku-buku untuk anak-anak');


ALTER TABLE loans DROP FOREIGN KEY loans_ibfk_2;
ALTER TABLE loans DROP COLUMN user_id;
SELECT * FROM fines;

DESC fines;