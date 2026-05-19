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

            header("Location: index.php?success=1");
            exit;
        } else {
            $error = "Gagal update peminjaman: " . $stmt_update->error;
        }
        $stmt_update->close();
    }
}

$pageTitle = "Edit Peminjaman | Perpus Smaknis";
?>

<?php include '../layouts/header.php'; ?>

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
                    <select name="status" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition" required>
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

<?php include '../layouts/footer.php'; ?>
