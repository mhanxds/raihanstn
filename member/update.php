<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

// Ambil data berdasarkan id dengan prepared statement
$stmt = $conn->prepare("SELECT id, nama, alamat, no_hp FROM members WHERE id = ?");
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
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');

    if (empty($nama)) {
        $error = "Nama member harus diisi!";
    } else {
        // Update dengan prepared statement
        $stmt = $conn->prepare("UPDATE members SET nama = ?, alamat = ?, no_hp = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nama, $alamat, $no_hp, $id);
        
        if ($stmt->execute()) {
            header("Location: index.php?success=1");
            exit;
        } else {
            $error = "Gagal update member: " . $stmt->error;
        }
        $stmt->close();
    }
}

$pageTitle = "Edit Member | Perpus Smaknis";
?>

<?php include '../layouts/header.php'; ?>

    <!-- CONTENT -->
    <main class="dashboard-content">

        <!-- HEADER -->
        <div class="glass-panel rounded-4 p-4 mb-4">

            <div class="d-flex align-items-center gap-3">

                <div>
                    <span class="school-badge mb-2">Member</span>
                    <h1 class="page-title mb-1">Edit Member</h1>
                    <p class="muted-text mb-0">Ubah data member.</p>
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
                    <input type="text" name="nama" class="form-control input-float"
                        value="<?= htmlspecialchars($data['nama']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <input type="text" name="alamat" class="form-control input-float"
                        value="<?= htmlspecialchars($data['alamat']) ?>">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Nomor Handphone</label>
                    <input type="text" name="no_hp" class="form-control input-float"
                        value="<?= htmlspecialchars($data['no_hp']) ?>">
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
