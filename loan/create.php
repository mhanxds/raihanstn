<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data member untuk dropdown
$members = $conn->query("SELECT id, nama FROM members ORDER BY nama ASC");
if (!$members) {
    die("Error loading members: " . $conn->error);
}

// Ambil data buku untuk dropdown dengan kategori
$books = $conn->query("SELECT b.id, b.judul, b.stok, c.nama AS kategori FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.stok > 0 ORDER BY b.judul ASC");
if (!$books) {
    die("Error loading books: " . $conn->error);
}

if (isset($_POST['submit'])) {
    $member_id = intval($_POST['member_id'] ?? 0);
    $book_id = intval($_POST['book_id'] ?? 0);
    $jumlah = intval($_POST['jumlah'] ?? 0);
    $tanggal_pinjam = date('Y-m-d');
    $tanggal_jatuh_tempo = trim($_POST['tanggal_jatuh_tempo'] ?? '');
    $user_id = $_SESSION['user_id'];

    if (empty($member_id)) {
        $error = "Pilih member terlebih dahulu!";
    } elseif (empty($book_id)) {
        $error = "Pilih buku terlebih dahulu!";
    } elseif ($jumlah <= 0) {
        $error = "Jumlah buku harus lebih dari 0!";
    } elseif (empty($tanggal_jatuh_tempo)) {
        $error = "Tanggal jatuh tempo harus diisi!";
    } else {
        // Cek stok buku
        $check_stok = $conn->prepare("SELECT stok FROM books WHERE id = ?");
        $check_stok->bind_param("i", $book_id);
        $check_stok->execute();
        $result = $check_stok->get_result();
        $book_data = $result->fetch_assoc();
        $check_stok->close();

        if (!$book_data || $book_data['stok'] < $jumlah) {
            $error = "Stok buku tidak cukup!";
        } else {
            // Insert ke tabel loans
            $stmt_loan = $conn->prepare("INSERT INTO loans (member_id, user_id, tanggal_pinjam, tanggal_jatuh_tempo, status) VALUES (?, ?, ?, ?, 'dipinjam')");
            $stmt_loan->bind_param("iiss", $member_id, $user_id, $tanggal_pinjam, $tanggal_jatuh_tempo);

            if ($stmt_loan->execute()) {
                $loan_id = $stmt_loan->insert_id;
                $stmt_loan->close();

                // Insert ke tabel loan_details
                $stmt_detail = $conn->prepare("INSERT INTO loan_details (loan_id, book_id, jumlah) VALUES (?, ?, ?)");
                $stmt_detail->bind_param("iii", $loan_id, $book_id, $jumlah);

                if ($stmt_detail->execute()) {
                    // Update stok buku
                    $stmt_stok = $conn->prepare("UPDATE books SET stok = stok - ? WHERE id = ?");
                    $stmt_stok->bind_param("ii", $jumlah, $book_id);
                    $stmt_stok->execute();
                    $stmt_stok->close();

                    header("Location: index.php?success=1");
                    exit;
                } else {
                    $error = "Gagal menambah detail peminjaman: " . $stmt_detail->error;
                }
                $stmt_detail->close();
            } else {
                $error = "Gagal membuat peminjaman: " . $stmt_loan->error;
            }
        }
    }
}

$pageTitle = "Tambah Peminjaman | Perpus Smaknis";
?>

<?php include '../layouts/header.php'; ?>

    <!-- CONTENT -->
    <main class="dashboard-content">

        <!-- HEADER -->
        <div class="glass-panel rounded-4 p-4 mb-4">

            <div class="d-flex align-items-center gap-3">

                <div>
                    <span class="school-badge mb-2">Peminjaman</span>
                    <h1 class="page-title mb-1">Tambah Peminjaman</h1>
                    <p class="muted-text mb-0">Buat data peminjaman buku baru.</p>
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
                    <select name="member_id" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition" required>
                        <option value="">-- Pilih Member --</option>
                        <?php while($row = $members->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nama']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Buku</label>
                    <select name="book_id" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php while($row = $books->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>">
                                <?= htmlspecialchars($row['judul']) ?> 
                                <?php if($row['kategori']): ?>
                                    | <?= htmlspecialchars($row['kategori']) ?>
                                <?php endif; ?>
                                (Stok: <?= $row['stok'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Buku</label>
                    <input type="number" name="jumlah" class="form-control input-float" min="1" value="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Pinjam</label>
                    <input type="text" class="form-control input-float" value="<?= date('d-m-Y') ?>" disabled>
                    <small class="muted-text">Tanggal pinjam otomatis hari ini</small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Tanggal Jatuh Tempo</label>
                    <input type="date" name="tanggal_jatuh_tempo" class="form-control input-float" min="<?= date('Y-m-d') ?>" required>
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
