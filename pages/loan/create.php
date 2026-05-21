<?php
session_start(); 
include '../../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: ../../auth/login.php");
    exit;
}

$members=$conn->query("SELECT id,nama FROM members ORDER BY nama");
$books=$conn->query("SELECT b.id,b.judul,b.stok FROM books b WHERE b.stok>0 ORDER BY b.judul");

if(isset($_POST['submit'])){
    $member_id=intval($_POST['member_id']??0);
    $tanggal_jatuh_tempo=trim($_POST['tanggal_jatuh_tempo']??'');
    $booksData=$_POST['books']??[];
    $tanggal_pinjam=date('Y-m-d');

    if(empty($member_id)){
        $error="Pilih member!";
    }
    elseif(empty($tanggal_jatuh_tempo)){
        $error="Tanggal jatuh tempo harus diisi!";
    }
    elseif(empty($booksData)){
        $error="Pilih minimal 1 buku!";
    }
    else{
        $valid=true; 
        $items=[];

        foreach($booksData as $item){
            $bid=intval($item['book_id']??0); 
            $qty=intval($item['jumlah']??0);

            if($bid<=0||$qty<=0) continue;

            $chk=$conn->query("SELECT stok FROM books WHERE id=$bid")->fetch_assoc();

            if(!$chk || $chk['stok']<$qty){
                $error="Stok buku tidak cukup!";
                $valid=false;
                break;
            }

            $items[]=[
                'book_id'=>$bid,
                'jumlah'=>$qty
            ];
        }

        if(empty($items)){
            $error="Pilih minimal 1 buku!";
            $valid=false;
        }

        if($valid){

            $conn->begin_transaction();

            try{

                // FIX ERROR DI SINI
                $stmt=$conn->prepare("
                    INSERT INTO loans 
                    (member_id,tanggal_pinjam,tanggal_jatuh_tempo,status) 
                    VALUES (?,?,?,'dipinjam')
                ");

                $stmt->bind_param(
                    "iss",
                    $member_id,
                    $tanggal_pinjam,
                    $tanggal_jatuh_tempo
                );

                $stmt->execute();

                $loan_id=$stmt->insert_id;

                $stmt->close();

                $stmtD=$conn->prepare("
                    INSERT INTO loan_details 
                    (loan_id,book_id,jumlah) 
                    VALUES (?,?,?)
                ");

                $stmtS=$conn->prepare("
                    UPDATE books 
                    SET stok=stok-? 
                    WHERE id=?
                ");

                foreach($items as $it){

                    $stmtD->bind_param(
                        "iii",
                        $loan_id,
                        $it['book_id'],
                        $it['jumlah']
                    );

                    $stmtD->execute();

                    $stmtS->bind_param(
                        "ii",
                        $it['jumlah'],
                        $it['book_id']
                    );

                    $stmtS->execute();
                }

                $stmtD->close();
                $stmtS->close();

                $conn->commit();

                header("Location: index.php?success=1");
                exit;

            }catch(Exception $e){

                $conn->rollback();

                $error="Gagal: ".$e->getMessage();
            }
        }
    }
}

$pageTitle="Tambah Peminjaman | Perpustakaan"; 
include '../../layouts/header.php';

$booksAll=$conn->query("SELECT b.id,b.judul,b.stok FROM books b WHERE b.stok>0 ORDER BY b.judul");

$bookOptions=[];

while($r=$booksAll->fetch_assoc()){
    $bookOptions[]=$r;
}

$membersAll=$conn->query("SELECT id,nama FROM members ORDER BY nama");
?>

<div class="glass-panel">
    <span class="school-badge">Peminjaman</span>
    <h1 class="page-title">Tambah Peminjaman</h1>
    <p class="muted-text" style="margin:0">
        Buat transaksi peminjaman baru. Bisa meminjam lebih dari 1 buku.
    </p>
</div>

<?php if(isset($error)):?>
<script>
document.addEventListener('DOMContentLoaded',function(){
    errorAlert('<?=addslashes($error)?>')
});
</script>
<?php endif;?>

<div class="glass-panel" style="margin-bottom:0">
<form method="POST">

    <!-- Section: Pilih Member -->
    <div class="form-section">

        <div class="form-section-title">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
            </svg>
            Peminjam
        </div>

        <div class="form-group" style="margin-bottom:0">
            <label class="form-label">
                Pilih Member 
                <span style="color:#ef4444">*</span>
            </label>

            <select name="member_id" class="form-select" required>
                <option value="">-- Pilih Member --</option>

                <?php while($r=$membersAll->fetch_assoc()):?>
                    <option value="<?=$r['id']?>">
                        <?=htmlspecialchars($r['nama'])?>
                    </option>
                <?php endwhile;?>
            </select>
        </div>
    </div>

    <!-- Section: Pilih Buku -->
    <div class="form-section">

        <div class="form-section-title">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
            </svg>
            Buku yang Dipinjam 
            <span style="color:#ef4444">*</span>
        </div>

        <div id="bookRows">

            <div class="book-row">

                <div class="form-group" style="margin-bottom:0">

                    <select name="books[0][book_id]" class="form-select book-select" required>

                        <option value="">-- Pilih Buku --</option>

                        <?php foreach($bookOptions as $b):?>
                            <option value="<?=$b['id']?>">
                                <?=htmlspecialchars($b['judul'])?> 
                                (Stok: <?=$b['stok']?>)
                            </option>
                        <?php endforeach;?>

                    </select>
                </div>

                <div class="form-group" style="margin-bottom:0">
                    <input type="number" 
                           name="books[0][jumlah]" 
                           class="form-input book-qty" 
                           min="1" 
                           value="1" 
                           placeholder="Jml" 
                           required>
                </div>

                <button type="button" 
                        class="btn-remove-book" 
                        onclick="removeBookRow(this)" 
                        title="Hapus baris">
                    ×
                </button>

            </div>
        </div>

        <button type="button" 
                class="btn-secondary" 
                style="margin-top:0.5rem;font-size:0.78rem;padding:0.45rem 0.85rem" 
                onclick="addBookRow()">

            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>

            Tambah Buku
        </button>
    </div>

    <!-- Section: Tanggal -->
    <div class="form-section">

        <div class="form-section-title">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            Jadwal Peminjaman
        </div>

        <div class="form-row form-row-2">

            <div class="form-group" style="margin-bottom:0">

                <label class="form-label">Tanggal Pinjam</label>

                <input type="text" 
                       class="form-input" 
                       value="<?=date('d-m-Y')?>" 
                       disabled>

                <small class="form-hint">
                    Otomatis hari ini
                </small>
            </div>

            <div class="form-group" style="margin-bottom:0">

                <label class="form-label">
                    Jatuh Tempo 
                    <span style="color:#ef4444">*</span>
                </label>

                <input type="date" 
                       name="tanggal_jatuh_tempo" 
                       class="form-input" 
                       min="<?=date('Y-m-d')?>" 
                       required>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:0.5rem;margin-top:0.25rem">
        <button type="submit" name="submit" class="btn-school">
            Simpan Peminjaman
        </button>

        <a href="index.php" class="btn-secondary">
            Kembali
        </a>
    </div>

</form>
</div>

<template id="bookRowTemplate">

    <div class="book-row">

        <div class="form-group" style="margin-bottom:0">

            <select class="form-select book-select" required>

                <option value="">-- Pilih Buku --</option>

                <?php foreach($bookOptions as $b):?>
                    <option value="<?=$b['id']?>">
                        <?=htmlspecialchars($b['judul'])?> 
                        (Stok: <?=$b['stok']?>)
                    </option>
                <?php endforeach;?>

            </select>
        </div>

        <div class="form-group" style="margin-bottom:0">
            <input type="number" 
                   class="form-input book-qty" 
                   min="1" 
                   value="1" 
                   placeholder="Jml" 
                   required>
        </div>

        <button type="button" 
                class="btn-remove-book" 
                onclick="removeBookRow(this)" 
                title="Hapus">
            ×
        </button>

    </div>

</template>

<?php include '../../layouts/footer.php';?>