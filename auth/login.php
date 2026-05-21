<?php
session_start(); include __DIR__.'/../config/koneksi.php';
if(isset($_POST['login'])){
    $username=trim($_POST['username']??'');$password=$_POST['password']??'';
    if(empty($username)||empty($password)){$error="Username dan password harus diisi!";}
    else{$stmt=$conn->prepare("SELECT id,username,password,role FROM users WHERE username=?");$stmt->bind_param("s",$username);$stmt->execute();$result=$stmt->get_result();
        if($result->num_rows>0){$user=$result->fetch_assoc();
            if(password_verify($password,$user['password'])){$_SESSION['login']=true;$_SESSION['user_id']=$user['id'];$_SESSION['username']=$user['username'];$_SESSION['role']=$user['role'];header("Location: ../index.php");exit;}
            else{$error="Username atau password salah!";}}else{$error="Username atau password salah!";}$stmt->close();}
}
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Perpustakaan</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<script>if(localStorage.getItem('theme')==='dark')document.documentElement.setAttribute('data-theme','dark');</script>
</head><body>
<div class="login-wrapper">
    <div class="login-glass">
        <div style="text-align:center;margin-bottom:1.5rem;">
            <div class="brand-mark brand-icon" style="width:48px;height:48px;border-radius:14px;margin:0 auto 0.75rem;">
                <svg viewBox="0 0 24 24" style="width:22px;height:22px;"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
            <h1 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.35rem;margin:0 0 0.15rem;color:var(--text)">Perpustakaan</h1>
            <p class="muted-text" style="margin:0;font-size:0.78rem;">Masuk ke sistem perpustakaan</p>
        </div>
        <?php if(isset($error)):?><script>document.addEventListener('DOMContentLoaded',function(){errorAlert('<?=addslashes($error)?>')});</script><?php endif;?>
        <form method="POST" style="display:flex;flex-direction:column;gap:0.75rem;">
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                    <input type="text" name="username" class="form-input" placeholder="Masukkan username" required>
                </div>
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                    <input type="password" name="password" class="form-input" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn-school" style="width:100%;justify-content:center;padding:0.6rem;margin-top:0.15rem;">Masuk ke Sistem</button>
        </form>
    </div>
</div>
<script src="../assets/js/script.js"></script>
</body></html>