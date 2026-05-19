<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');

    if (empty($nama)) {
        $error = "Nama member harus diisi!";
    } else {
        // Gunakan prepared statement untuk keamanan
        $stmt = $conn->prepare("INSERT INTO members (nama, alamat, no_hp) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $alamat, $no_hp);
        
        if ($stmt->execute()) {
            header("Location: index.php?success=1");
            exit;
        } else {
            $error = "Gagal menambah member: " . $stmt->error;
        }
        $stmt->close();
    }
}

$pageTitle = "Tambah Member | Perpus Smaknis";
?>

<?php include '../layouts/header.php'; ?>

    <!-- CONTENT -->
    <main class="dashboard-content">

        <!-- HEADER -->
        <div class="glass-panel rounded-4 p-4 mb-4">

            <div class="d-flex align-items-center gap-3">

                <div>
                    <span class="school-badge mb-2">Member</span>
                    <h1 class="page-title mb-1">Tambah Member</h1>
                    <p class="muted-text mb-0">Masukkan data member baru.</p>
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
                    <label class="form-label fw-semibold">Nama Member</label>
                    <input type="text" name="nama" class="form-control input-float" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <input type="text" name="alamat" class="form-control input-float">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Handphone</label>
                    <input type="text" name="no_hp" class="form-control input-float">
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