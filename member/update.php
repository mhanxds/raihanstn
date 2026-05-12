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
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal update member: " . $stmt->error;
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
    <title>Edit Member | Perpus Smaknis</title>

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

            <div class="sidebar-section-label">Menu</div>
            <div class="sidebar-links">
                <a href="../index.php" class="sidebar-link">Dashboard</a>
                <a href="../member/index.php" class="sidebar-link active">Member</a>
                <a href="../buku/index.php" class="sidebar-link">Buku</a>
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
                    <span class="school-badge mb-2">Member</span>
                    <h1 class="page-title mb-1">Edit Member</h1>
                    <p class="muted-text mb-0">Ubah data member.</p>
                </div>

            </div>

        </div>

        <!-- FORM -->
        <div class="glass-panel rounded-4 p-4">

            <?php if(isset($error)) echo "<div class='alert alert-danger border-0 mb-3'>" . htmlspecialchars($error) . "</div>"; ?>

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

</div>

</body>
</html>
