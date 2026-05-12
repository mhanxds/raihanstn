<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$loan_id = intval($_GET['id'] ?? 0);

// Ambil data peminjaman
$stmt = $conn->prepare("
    SELECT 
        l.id,
        l.member_id,
        m.nama as member_nama,
        l.tanggal_pinjam,
        l.tanggal_jatuh_tempo,
        l.tanggal_kembali,
        l.status,
        b.judul as buku_judul,
        c.nama as kategori,
        ld.book_id,
        ld.jumlah
    FROM loans l
    JOIN members m ON l.member_id = m.id
    JOIN loan_details ld ON l.id = ld.loan_id
    JOIN books b ON ld.book_id = b.id
    LEFT JOIN categories c ON b.category_id = c.id
    WHERE l.id = ?
");
$stmt->bind_param("i", $loan_id);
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
    $tanggal_jatuh_tempo = trim($_POST['tanggal_jatuh_tempo'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $tanggal_kembali = $status == 'kembali' ? date('Y-m-d') : NULL;

    if (empty($tanggal_jatuh_tempo)) {
        $error = "Tanggal jatuh tempo harus diisi!";
    } else {
        $stmt_update = $conn->prepare("UPDATE loans SET tanggal_jatuh_tempo = ?, status = ?, tanggal_kembali = ? WHERE id = ?");
        $stmt_update->bind_param("sssi", $tanggal_jatuh_tempo, $status, $tanggal_kembali, $loan_id);

        if ($stmt_update->execute()) {
            // Jika status berubah menjadi kembali, kembalikan stok buku
            if ($status == 'kembali' && $data['status'] == 'dipinjam') {
                $stmt_stok = $conn->prepare("UPDATE books SET stok = stok + ? WHERE id = ?");
                $stmt_stok->bind_param("ii", $data['jumlah'], $data['book_id']);
                $stmt_stok->execute();
                $stmt_stok->close();
            }

            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal update peminjaman: " . $stmt_update->error;
        }
        $stmt_update->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman | Perpus Smaknis</title>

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
                <a href="../member/index.php" class="sidebar-link">Member</a>
                <a href="../buku/index.php" class="sidebar-link">Buku</a>
                <a href="../loan/index.php" class="sidebar-link active">Peminjaman</a>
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
                    <span class="school-badge mb-2">Peminjaman</span>
                    <h1 class="page-title mb-1">Edit Peminjaman</h1>
                    <p class="muted-text mb-0">Ubah status peminjaman buku.</p>
                </div>

            </div>

        </div>

        <!-- FORM -->
        <div class="glass-panel rounded-4 p-4">

            <?php if(isset($error)) echo "<div class='alert alert-danger border-0 mb-3'>" . htmlspecialchars($error) . "</div>"; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Member</label>
                    <input type="text" class="form-control input-float" value="<?= htmlspecialchars($data['member_nama']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Buku</label>
                    <input type="text" class="form-control input-float" value="<?= htmlspecialchars($data['buku_judul']) ?> <?php echo ($data['kategori'] ? '| ' . htmlspecialchars($data['kategori']) : ''); ?> (Jumlah: <?= $data['jumlah'] ?>)" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Pinjam</label>
                    <input type="text" class="form-control input-float" value="<?= date('d-m-Y', strtotime($data['tanggal_pinjam'])) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Jatuh Tempo</label>
                    <input type="date" name="tanggal_jatuh_tempo" class="form-control input-float"
                        value="<?= $data['tanggal_jatuh_tempo'] ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select input-float" required>
                        <option value="dipinjam" <?= $data['status'] == 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                        <option value="kembali" <?= $data['status'] == 'kembali' ? 'selected' : '' ?>>Kembali</option>
                    </select>
                    <small class="muted-text">Saat status diubah menjadi "Kembali", tanggal kembali akan otomatis diisi dan stok buku dikembalikan.</small>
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
