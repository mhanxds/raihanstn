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

                    header("Location: index.php");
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
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman | Perpus Smaknis</title>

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
                    <h1 class="page-title mb-1">Tambah Peminjaman</h1>
                    <p class="muted-text mb-0">Buat data peminjaman buku baru.</p>
                </div>

            </div>

        </div>

        <!-- FORM -->
        <div class="glass-panel rounded-4 p-4">

            <?php if(isset($error)) echo "<div class='alert alert-danger border-0 mb-3'>" . htmlspecialchars($error) . "</div>"; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Member</label>
                    <select name="member_id" class="form-select input-float" required>
                        <option value="">-- Pilih Member --</option>
                        <?php while($row = $members->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nama']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Buku</label>
                    <select name="book_id" class="form-select input-float" required>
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

</div>

</body>
</html>
