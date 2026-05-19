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
    $tahun_terbit = !empty($_POST['tahun_terbit']) ? intval($_POST['tahun_terbit']) : null;
    $isbn = trim($_POST['isbn'] ?? '');
    $stok = intval($_POST['stok'] ?? 0);

    if (empty($judul)) {
        $error = "Judul buku harus diisi!";
    } else {
        // Update dengan prepared statement
        $stmt = $conn->prepare("UPDATE books SET category_id = ?, judul = ?, penulis = ?, penerbit = ?, tahun_terbit = ?, isbn = ?, stok = ? WHERE id = ?");
        $stmt->bind_param("isssisii", $category_id, $judul, $penulis, $penerbit, $tahun_terbit, $isbn, $stok, $id);
        
        if ($stmt->execute()) {
            header("Location: index.php?success=1");
            exit;
        } else {
            $error = "Gagal update buku: " . $stmt->error;
        }
        $stmt->close();
    }
}

$pageTitle = "Edit Buku | Perpus Smaknis";
?>

<?php include '../layouts/header.php'; ?>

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

        <!-- NOTIF ERROR -->
        <?php if(isset($error)): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                errorAlert('<?php echo addslashes($error); ?>');
            });
        </script>
        <?php endif; ?>

        <!-- FORM -->
        <div class="glass-panel rounded-4 p-4">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="category_id" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition" id="categorySelect">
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

<?php include '../layouts/footer.php'; ?>

<script>
    // Load categories dengan selectedId untuk update form
    document.addEventListener('DOMContentLoaded', function() {
        const selectedId = <?= json_encode($data['category_id']) ?>;
        loadCategories(selectedId);
    });
</script>
