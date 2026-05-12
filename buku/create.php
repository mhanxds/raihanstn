<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    $judul = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $penerbit = trim($_POST['penerbit'] ?? '');
    $tahun_terbit = !empty($_POST['tahun_terbit']) ? trim($_POST['tahun_terbit']) : null;
    $isbn = trim($_POST['isbn'] ?? '');
    $stok = intval($_POST['stok'] ?? 0);

    if (empty($judul)) {
        $error = "Judul buku harus diisi!";
    } else {
        // Gunakan prepared statement untuk keamanan
        $stmt = $conn->prepare("INSERT INTO books (category_id, judul, penulis, penerbit, tahun_terbit, isbn, stok) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssi", $category_id, $judul, $penulis, $penerbit, $tahun_terbit, $isbn, $stok);
        
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menambah buku: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku | Perpus Smaknis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar-panel">
        <div>

            <div class="sidebar-brand mb-4">
                <span class="brand-mark brand-mark-sm brand-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M5 4.5C5 3.12 6.12 2 7.5 2H20v16H7.5C6.12 18 5 19.12 5 20.5V4.5Z"></path>
                        <path d="M7.5 18H20"></path>
                        <path d="M7.5 4H18v12H7.5"></path>
                    </svg>
                </span>

                <div>
                    <div class="brand-title h5 mb-0">Perpus Smaknis</div>
                    <small class="muted-text">Sistem perpustakaan</small>
                </div>
            </div>

            <div class="sidebar-links">
                <a href="../index.php" class="sidebar-link">Home</a>
                <a href="../member/index.php" class="sidebar-link">Member</a>
                <a href="index.php" class="sidebar-link active">Buku</a>
                <a href="../loan/index.php" class="sidebar-link">Peminjaman</a>
            </div>
        </div>

        <a href="../auth/logout.php" class="sidebar-logout">Logout</a>
    </aside>

    <!-- CONTENT -->
    <main class="dashboard-content">

        <!-- HEADER -->
        <div class="glass-panel rounded-4 p-4 mb-4">

            <div class="d-flex align-items-center gap-3">

                <div>
                    <span class="school-badge mb-2">Buku</span>
                    <h1 class="page-title mb-1">Tambah Buku</h1>
                    <p class="muted-text mb-0">Masukkan data buku baru.</p>
                </div>

            </div>

        </div>

        <!-- FORM -->
        <div class="glass-panel rounded-4 p-4">

            <?php if(isset($error)) echo "<div class='alert alert-danger border-0 mb-3'>" . htmlspecialchars($error) . "</div>"; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <div class="d-flex gap-2">
                        <select name="category_id" class="form-select input-float" id="categorySelect">
                            <option value="">-- Pilih Kategori --</option>
                        </select>
                        <button type="button" class="btn-add-category" onclick="toggleFloatingForm()" title="Tambah Kategori">
                            +
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">ISBN <small class="text-muted">(tekan Enter untuk auto-fill)</small></label>
                    <div class="input-group">
                        <input type="text" name="isbn" id="isbnInput" class="form-control input-float" placeholder="Masukkan ISBN untuk auto-fill data">
                        <span id="isbnStatus" class="input-group-text" style="background: transparent; border: 1px solid rgba(148, 163, 184, 0.28); border-left: none;"></span>
                    </div>
                    <small id="isbnMessage" class="text-muted d-block mt-1"></small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Buku</label>
                    <input type="text" name="judul" id="judulInput" class="form-control input-float" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Penulis</label>
                    <input type="text" name="penulis" id="penulisInput" class="form-control input-float">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Penerbit</label>
                    <input type="text" name="penerbit" id="penerbitInput" class="form-control input-float">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="tahunInput" class="form-control input-float">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok" class="form-control input-float" value="0">
                </div>

                <button type="submit" name="submit" class="btn btn-school text-white">
                    Simpan
                </button>

                <a href="index.php" class="btn btn-light ms-2">
                    Kembali
                </a>

            </form>

        </div>

    </main>

</div>

</body>
</html>

<script>
// Handle ISBN lookup
document.getElementById('isbnInput').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') {
        lookupISBN(this.value);
    }
});

document.getElementById('isbnInput').addEventListener('blur', function() {
    if (this.value.trim() !== '') {
        lookupISBN(this.value);
    }
});

function lookupISBN(isbn) {
    isbn = isbn.trim();
    
    if (!isbn) {
        return;
    }

    const statusEl = document.getElementById('isbnStatus');
    const messageEl = document.getElementById('isbnMessage');
    
    statusEl.innerHTML = '<span style="color: #f59e0b;">⏳</span>';
    messageEl.textContent = 'Mencari data buku...';
    messageEl.style.color = '#64748b';

    fetch('api_isbn.php?isbn=' + encodeURIComponent(isbn))
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const bookData = data.data;
                
                // Auto-fill fields
                document.getElementById('judulInput').value = bookData.judul || '';
                document.getElementById('penulisInput').value = bookData.penulis || '';
                document.getElementById('penerbitInput').value = bookData.penerbit || '';
                document.getElementById('tahunInput').value = bookData.tahun_terbit || '';
                
                statusEl.innerHTML = '<span style="color: #22c55e;">✓</span>';
                messageEl.textContent = 'Data buku ditemukan dan di-fill otomatis!';
                messageEl.style.color = '#22c55e';
            } else {
                statusEl.innerHTML = '<span style="color: #ef4444;">✗</span>';
                messageEl.textContent = data.message || 'Buku tidak ditemukan';
                messageEl.style.color = '#ef4444';
            }
        })
        .catch(error => {
            statusEl.innerHTML = '<span style="color: #ef4444;">✗</span>';
            messageEl.textContent = 'Gagal mencari data: ' + error.message;
            messageEl.style.color = '#ef4444';
            console.error('Error:', error);
        });
}
</script>
</body>
</html>

<style>
.btn-add-category {
    width: 44px;
    height: 44px;
    padding: 0;
    border: 2px solid var(--school-blue);
    background: white;
    color: var(--school-blue);
    border-radius: 8px;
    font-size: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.btn-add-category:hover {
    background: var(--school-blue);
    color: white;
    transform: scale(1.05);
}

.floating-form-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 999;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.floating-form-overlay.active {
    display: flex;
    opacity: 1;
}

.floating-form {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.90) 100%);
    backdrop-filter: blur(10px);
    border: 1px solid var(--school-border);
    border-radius: 16px;
    box-shadow: 0 16px 64px rgba(0, 0, 0, 0.15), 0 0 1px rgba(0, 0, 0, 0.1);
    padding: 32px;
    color: var(--school-text);
    width: 90%;
    max-width: 420px;
    transform: scale(0.95) translateY(20px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.floating-form-overlay.active .floating-form {
    transform: scale(1) translateY(0);
    opacity: 1;
}

.floating-form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid #f0f2f5;
}

.floating-form-title {
    font-weight: 700;
    margin: 0;
    font-size: 18px;
    background: linear-gradient(135deg, var(--school-blue) 0%, var(--school-cyan) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.floating-form-close {
    background: none;
    border: none;
    color: var(--school-muted);
    font-size: 24px;
    cursor: pointer;
    padding: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    border-radius: 6px;
}

.floating-form-close:hover {
    background: #f0f2f5;
    color: var(--school-text);
}

.floating-form input,
.floating-form textarea {
    background: rgba(37, 99, 235, 0.03) !important;
    border: 1px solid #e8ebf0 !important;
    color: var(--school-text) !important;
    margin-bottom: 14px;
    border-radius: 8px !important;
    font-size: 14px;
    transition: all 0.2s;
}

.floating-form input::placeholder,
.floating-form textarea::placeholder {
    color: var(--school-muted);
}

.floating-form input:focus,
.floating-form textarea:focus {
    border: 1px solid var(--school-blue) !important;
    background: white !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1) !important;
    outline: none;
}

.floating-form .btn-submit {
    background: linear-gradient(135deg, var(--school-blue) 0%, var(--school-cyan) 100%);
    color: white;
    font-weight: 600;
    width: 100%;
    border: none;
    padding: 11px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    margin-top: 8px;
    font-size: 14px;
}

.floating-form .btn-submit:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(37, 99, 235, 0.3);
}

.floating-form .btn-submit:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.floating-form .message {
    padding: 11px 14px;
    border-radius: 6px;
    margin-bottom: 14px;
    font-size: 13px;
}

.floating-form .message.success {
    background: rgba(76, 175, 80, 0.1);
    border-left: 3px solid #4caf50;
    color: #2e7d32;
}

.floating-form .message.error {
    background: rgba(244, 67, 54, 0.1);
    border-left: 3px solid #f44336;
    color: #c62828;
}

@media (max-width: 480px) {
    .floating-form {
        width: 95%;
        padding: 24px;
    }

    .floating-form-title {
        font-size: 16px;
    }

    .btn-add-category {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
}
</style>

<!-- Floating Form Overlay -->
<div class="floating-form-overlay" id="floatingOverlay" onclick="event.target.id === 'floatingOverlay' && toggleFloatingForm()">
    <div class="floating-form" id="floatingForm">
        <div class="floating-form-header">
            <h4 class="floating-form-title">Tambah Kategori</h4>
            <button class="floating-form-close" onclick="toggleFloatingForm()">×</button>
        </div>
        <div id="floatingMessage"></div>
        <input type="text" id="categoryName" class="form-control" placeholder="Nama Kategori" required>
        <textarea id="categoryDesc" class="form-control" placeholder="Deskripsi (opsional)" rows="2"></textarea>
        <button class="btn-submit" id="submitBtn" onclick="tambahKategori()">Simpan Kategori</button>
    </div>
</div>

<script>
// Load categories saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    loadCategories();
});

function loadCategories() {
    const formData = new FormData();
    formData.append('action', 'load_categories');

    fetch('add_category.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data) {
            const selectElement = document.getElementById('categorySelect');
            const currentValue = selectElement.value;
            
            // Clear existing options except the first one
            while (selectElement.options.length > 1) {
                selectElement.remove(1);
            }
            
            // Add all categories
            data.data.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.nama;
                selectElement.appendChild(option);
            });
        }
    })
    .catch(error => console.error('Error loading categories:', error));
}

function toggleFloatingForm() {
    const overlay = document.getElementById('floatingOverlay');
    overlay.classList.toggle('active');
    
    if (!overlay.classList.contains('active')) {
        document.getElementById('floatingMessage').innerHTML = '';
        document.getElementById('categoryName').value = '';
        document.getElementById('categoryDesc').value = '';
    }
}

function tambahKategori() {
    const nama = document.getElementById('categoryName').value.trim();
    const deskripsi = document.getElementById('categoryDesc').value.trim();
    const messageDiv = document.getElementById('floatingMessage');
    const submitBtn = document.getElementById('submitBtn');

    if (!nama) {
        messageDiv.innerHTML = '<div class="message error">Nama kategori harus diisi!</div>';
        return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'Menyimpan...';

    const formData = new FormData();
    formData.append('action', 'add_category');
    formData.append('nama', nama);
    formData.append('deskripsi', deskripsi);

    fetch('add_category.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Simpan Kategori';

        if (data.success) {
            messageDiv.innerHTML = '<div class="message success">✓ Kategori berhasil ditambahkan!</div>';
            document.getElementById('categoryName').value = '';
            document.getElementById('categoryDesc').value = '';
            
            // Reload categories
            loadCategories();
            
            setTimeout(() => {
                toggleFloatingForm();
                messageDiv.innerHTML = '';
            }, 1500);
        } else {
            messageDiv.innerHTML = '<div class="message error">✗ ' + (data.message || 'Gagal menambahkan kategori') + '</div>';
        }
    })
    .catch(error => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Simpan Kategori';
        messageDiv.innerHTML = '<div class="message error">✗ Error: ' + error.message + '</div>';
    });
}

// Close saat tekan Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const overlay = document.getElementById('floatingOverlay');
        if (overlay.classList.contains('active')) {
            toggleFloatingForm();
        }
    }
});
</script>