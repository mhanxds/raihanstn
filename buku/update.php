<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

// Ambil data berdasarkan id dengan prepared statement
$stmt = $conn->prepare("SELECT id, category_id, judul, penulis, penerbit, tahun_terbit, isbn, stok FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: index.php");
    exit;
}

// Update data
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
        // Update dengan prepared statement
        $stmt = $conn->prepare("UPDATE books SET category_id = ?, judul = ?, penulis = ?, penerbit = ?, tahun_terbit = ?, isbn = ?, stok = ? WHERE id = ?");
        $stmt->bind_param("issssiii", $category_id, $judul, $penulis, $penerbit, $tahun_terbit, $isbn, $stok, $id);
        
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal update buku: " . $stmt->error;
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
    <title>Edit Buku | Perpus Smaknis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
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
                    <h1 class="page-title mb-1">Edit Buku</h1>
                    <p class="muted-text mb-0">Ubah data buku.</p>
                </div>

            </div>

        </div>

        <!-- FORM -->
        <div class="glass-panel rounded-4 p-4">

            <?php if(isset($error)) echo "<div class='alert alert-danger border-0 mb-3'>" . htmlspecialchars($error) . "</div>"; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="category_id" class="form-select input-float" id="categorySelect">
                        <option value="">-- Pilih Kategori --</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Buku</label>
                    <input type="text" name="judul" class="form-control input-float"
                        value="<?= htmlspecialchars($data['judul']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Penulis</label>
                    <input type="text" name="penulis" class="form-control input-float"
                        value="<?= htmlspecialchars($data['penulis']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control input-float"
                        value="<?= htmlspecialchars($data['penerbit']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control input-float"
                        value="<?= $data['tahun_terbit'] ?>" min="1900" max="2099">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">ISBN</label>
                    <input type="text" name="isbn" class="form-control input-float"
                        value="<?= htmlspecialchars($data['isbn']) ?>">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok" class="form-control input-float"
                        value="<?= $data['stok'] ?>" min="0">
                </div>

                <button type="submit" name="submit" class="btn btn-school text-white">
                    Update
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
// Load categories saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    loadCategories(<?= json_encode($data['category_id']) ?>);
});

function loadCategories(selectedId = null) {
    const formData = new FormData();
    formData.append('action', 'load_categories');

    fetch('../buku/add_category.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data) {
            const selectElement = document.getElementById('categorySelect');
            
            // Clear existing options except the first one
            while (selectElement.options.length > 1) {
                selectElement.remove(1);
            }
            
            // Add all categories
            data.data.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.nama;
                if (selectedId && category.id === parseInt(selectedId)) {
                    option.selected = true;
                }
                selectElement.appendChild(option);
            });
        }
    })
    .catch(error => console.error('Error loading categories:', error));
}
</script>