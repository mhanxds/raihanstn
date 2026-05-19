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
    $tahun_terbit = !empty($_POST['tahun_terbit']) ? intval($_POST['tahun_terbit']) : null;
    $isbn = trim($_POST['isbn'] ?? '');
    $stok = intval($_POST['stok'] ?? 0);

    if (empty($judul)) {
        $error = "Judul buku harus diisi!";
    } elseif (empty($category_id)) {
        $error = "Kategori buku harus dipilih!";
    } else {
        // Gunakan prepared statement untuk keamanan
        $stmt = $conn->prepare("INSERT INTO books (category_id, judul, penulis, penerbit, tahun_terbit, isbn, stok) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssisi", $category_id, $judul, $penulis, $penerbit, $tahun_terbit, $isbn, $stok);
        
        if ($stmt->execute()) {
            header("Location: index.php?success=1");
            exit;
        } else {
            $error = "Gagal menambah buku: " . $stmt->error;
        }
        $stmt->close();
    }
}

$pageTitle = "Tambah Buku | Perpus Smaknis";
?>

<?php include '../layouts/header.php'; ?>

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

        <!-- NOTIF ERROR -->
        <?php if(isset($error)): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                errorAlert('<?php echo addslashes($error); ?>');
            });
        </script>
        <?php endif; ?>

        <div class="glass-panel rounded-4 p-4">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <div class="d-flex gap-2">
                        <select name="category_id" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition" id="categorySelect">
                            <option value="">-- Pilih Kategori --</option>
                        </select>
                        <button type="button" class="btn-add-category" onclick="toggleFloatingForm()" title="Tambah Kategori">
                            +
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Buku</label>
                    <input type="text" name="judul" class="form-control input-float" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Penulis</label>
                    <input type="text" name="penulis" class="form-control input-float">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control input-float">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control input-float">
                </div>

                <div class="mb-3">
                <label class="form-label fw-semibold">ISBN</label>
                <input type="text" name="isbn" class="form-control input-float">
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

<?php include '../layouts/footer.php'; ?>

<script>
    // Load categories saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        loadCategories();
    });
</script>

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
