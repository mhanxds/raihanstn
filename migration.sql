-- =============================================
-- MIGRATION: Tambah tabel authors & publishers
-- =============================================

-- 1. Tabel AUTHORS
CREATE TABLE IF NOT EXISTS authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel PUBLISHERS
CREATE TABLE IF NOT EXISTS publishers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Migrasi data penulis dari books ke authors
INSERT IGNORE INTO authors (nama)
SELECT DISTINCT penulis FROM books WHERE penulis IS NOT NULL AND penulis != '';

-- 4. Migrasi data penerbit dari books ke publishers
INSERT IGNORE INTO publishers (nama)
SELECT DISTINCT penerbit FROM books WHERE penerbit IS NOT NULL AND penerbit != '';

-- 5. Tambah kolom FK di books
ALTER TABLE books ADD COLUMN author_id INT NULL AFTER category_id;
ALTER TABLE books ADD COLUMN publisher_id INT NULL AFTER author_id;

-- 6. Update FK berdasarkan data yang sudah dimigrasi
UPDATE books b
JOIN authors a ON b.penulis = a.nama
SET b.author_id = a.id;

UPDATE books b
JOIN publishers p ON b.penerbit = p.nama
SET b.publisher_id = p.id;

-- 7. Hapus kolom text lama
ALTER TABLE books DROP COLUMN penulis;
ALTER TABLE books DROP COLUMN penerbit;

-- 8. Tambah foreign key
ALTER TABLE books ADD FOREIGN KEY (author_id) REFERENCES authors(id) ON DELETE SET NULL;
ALTER TABLE books ADD FOREIGN KEY (publisher_id) REFERENCES publishers(id) ON DELETE SET NULL;

-- 9. Tambah kolom nama ke users jika belum ada (untuk header profile)
-- (sudah ada dari schema awal)
