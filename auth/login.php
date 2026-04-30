<?php
include __DIR__ . '/../koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = ($_POST['password']);

    $query = $conn->query("SELECT username, password FROM users WHERE username='$username' AND password='$password'");
    
    if ($query->num_rows > 0) {
        $_SESSION['login'] = true;
        header("Location: ../index.php");
        exit;
    } else {
        $error = "Login gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Perpus Smaknis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-4 col-md-6">
            <div class="login-glass p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="brand-mark mx-auto mb-3 brand-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" role="img" aria-label="Buku">
                            <path d="M5 4.5C5 3.12 6.12 2 7.5 2H20v16H7.5C6.12 18 5 19.12 5 20.5V4.5Z"></path>
                            <path d="M7.5 18H20"></path>
                            <path d="M7.5 4H18v12H7.5"></path>
                        </svg>
                    </div>
                    <h1 class="brand-title h3 mb-2">Perpus Smaknis</h1>
                    <p class="muted-text mb-0">Masuk ke sistem.</p>
                </div>

                <?php if(isset($error)) echo "<div class='alert alert-danger border-0'>" . htmlspecialchars($error) . "</div>"; ?>

                <form method="POST" class="vstack gap-3">
                    <div>
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control input-float" placeholder="Masukkan username" required>
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control input-float" placeholder="Masukkan password" required>
                    </div>
                    <button name="login" class="btn btn-school text-white fw-semibold w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>