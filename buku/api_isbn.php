<?php
header('Content-Type: application/json');

$isbn = isset($_GET['isbn']) ? trim($_GET['isbn']) : '';

if (empty($isbn)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'ISBN harus diisi'
    ]);
    exit;
}

try {
    $url = "https://openlibrary.org/api/books?bibkeys=ISBN:{$isbn}&jscmd=details&format=json";
    
    // Gunakan context untuk disable SSL verification jika diperlukan
    $context = stream_context_create([
        "ssl" => [
            "verify_peer" => false,
            "verify_peer_name" => false,
        ]
    ]);
    
    $response = @file_get_contents($url, false, $context);
    
    if ($response === false) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal koneksi ke OpenLibrary'
        ]);
        exit;
    }
    
    $data = json_decode($response, true);
    $bookKey = "ISBN:{$isbn}";
    
    if (!isset($data[$bookKey])) {
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'message' => 'Buku tidak ditemukan'
        ]);
        exit;
    }
    
    $bookData = $data[$bookKey];
    $details = $bookData['details'] ?? [];
    
    // Extract author
    $penulis = null;
    if (!empty($details['authors'])) {
        $author = $details['authors'][0];
        if (is_array($author) && isset($author['name'])) {
            $penulis = $author['name'];
        } elseif (is_string($author)) {
            $penulis = $author;
        }
    }
    
    // Extract publisher
    $penerbit = null;
    if (!empty($details['publishers'])) {
        $publisher = $details['publishers'][0];
        if (is_array($publisher) && isset($publisher['name'])) {
            $penerbit = $publisher['name'];
        } elseif (is_string($publisher)) {
            $penerbit = $publisher;
        }
    }
    
    // Extract year
    $tahun_terbit = null;
    if (!empty($details['publish_date'])) {
        // Extract year from publish_date (e.g., "2003" or "January 1, 2003")
        preg_match('/\d{4}/', $details['publish_date'], $matches);
        if (!empty($matches)) {
            $tahun_terbit = $matches[0];
        }
    }
    
    $result = [
        'judul' => $details['title'] ?? null,
        'penulis' => $penulis,
        'penerbit' => $penerbit,
        'tahun_terbit' => $tahun_terbit,
        'isbn' => $isbn
    ];
    
    echo json_encode([
        'status' => 'success',
        'data' => $result
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal ambil data ISBN: ' . $e->getMessage()
    ]);
}
?>
