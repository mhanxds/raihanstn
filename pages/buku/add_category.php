<?php
session_start();
include '../../config/koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_category') {
        $nama = trim($_POST['nama'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        
        // Validasi
        if (empty($nama)) {
            echo json_encode(['success' => false, 'message' => 'Nama kategori harus diisi']);
            exit;
        }
        
        // Cek duplikat
        $check = $conn->prepare("SELECT id FROM categories WHERE nama = ?");
        $check->bind_param("s", $nama);
        $check->execute();
        $result = $check->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Kategori sudah ada']);
            exit;
        }
        $check->close();
        
        // Insert kategori baru
        $stmt = $conn->prepare("INSERT INTO categories (nama, deskripsi) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $deskripsi);
        
        if ($stmt->execute()) {
            $category_id = $conn->insert_id;
            echo json_encode([
                'success' => true, 
                'message' => 'Kategori berhasil ditambahkan',
                'id' => $category_id,
                'nama' => htmlspecialchars($nama)
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan kategori']);
        }
        $stmt->close();
    } 
    else if ($action === 'load_categories') {
        // Load semua kategori untuk dropdown
        $query = $conn->prepare("SELECT id, nama FROM categories ORDER BY nama ASC");
        $query->execute();
        $result = $query->get_result();
        
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
        
        echo json_encode(['success' => true, 'data' => $categories]);
        $query->close();
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>
