console.log("Dashboard loaded");

// Disable scroll untuk input number
document.addEventListener("DOMContentLoaded", function() {
    console.log("Siap digunakan");
    
    const numberInputs = document.querySelectorAll('input[type="number"]');
    numberInputs.forEach(input => {
        input.addEventListener('wheel', function(e) {
            e.preventDefault();
        }, { passive: false });
    });

    // Initialize confirmation modal
    initConfirmModal();
});

// Inisialisasi confirmation modal
function initConfirmModal() {
    const overlay = document.getElementById('confirmOverlay');
    if (overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                closeConfirmDialog();
            }
        });
    }
}

/* =========================
   KATEGORI BUKU
========================= */

// Load categories saat halaman dimuat
function loadCategories(selectedId = null) {
    const formData = new FormData();
    formData.append('action', 'load_categories');

    const categorySelect = document.getElementById('categorySelect');
    if (!categorySelect) return;

    fetch('add_category.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data) {
            const currentValue = categorySelect.value;
            
            // Clear existing options except the first one
            while (categorySelect.options.length > 1) {
                categorySelect.remove(1);
            }
            
            // Add all categories
            data.data.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.nama;
                if (selectedId && category.id === parseInt(selectedId)) {
                    option.selected = true;
                }
                categorySelect.appendChild(option);
            });
        }
    })
    .catch(error => console.error('Error loading categories:', error));
}


function toggleFloatingForm() {
    const overlay = document.getElementById('floatingOverlay');
    if (!overlay) return;
    
    overlay.classList.toggle('active');
    
    if (!overlay.classList.contains('active')) {
        const messageDiv = document.getElementById('floatingMessage');
        const categoryName = document.getElementById('categoryName');
        const categoryDesc = document.getElementById('categoryDesc');
        
        if (messageDiv) messageDiv.innerHTML = '';
        if (categoryName) categoryName.value = '';
        if (categoryDesc) categoryDesc.value = '';
    }
}

function tambahKategori() {
    const categoryName = document.getElementById('categoryName');
    const categoryDesc = document.getElementById('categoryDesc');
    const messageDiv = document.getElementById('floatingMessage');
    const submitBtn = document.getElementById('submitBtn');

    if (!categoryName || !categoryDesc || !messageDiv || !submitBtn) return;

    const nama = categoryName.value.trim();
    const deskripsi = categoryDesc.value.trim();

    if (!nama) {
        messageDiv.innerHTML = '<div class="message error">Nama kategori harus diisi!</div>';
        return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'Menyimpan...';

    const formData = new FormData();
    formData.append('action', 'add_category');
    formData.append('nama', nama);
    formData.append('deskripsi', deskripsi);

    fetch('add_category.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Simpan Kategori';

        if (data.success) {
            messageDiv.innerHTML = '<div class="message success">✓ Kategori berhasil ditambahkan!</div>';
            categoryName.value = '';
            categoryDesc.value = '';
            
            // Reload categories
            loadCategories();
            
            setTimeout(() => {
                toggleFloatingForm();
                messageDiv.innerHTML = '';
            }, 1500);
        } else {
            messageDiv.innerHTML = '<div class="message error">✗ ' + (data.message || 'Gagal menambahkan kategori') + '</div>';
        }
    })
    .catch(error => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Simpan Kategori';
        messageDiv.innerHTML = '<div class="message error">✗ Error: ' + error.message + '</div>';
    });
}

// Close saat tekan Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const overlay = document.getElementById('floatingOverlay');
        if (overlay && overlay.classList.contains('active')) {
            toggleFloatingForm();
        }
    }
});

/* =========================
   CUSTOM CONFIRMATION
========================= */

let confirmCallback = null;

function showConfirmDialog(message, onConfirm, onCancel = null) {
    const overlay = document.getElementById('confirmOverlay');
    const messageEl = document.getElementById('confirmMessage');
    const confirmBtn = document.getElementById('confirmBtn');
    
    if (!overlay || !messageEl) {
        console.error('Confirmation modal elements not found');
        // Fallback ke confirm default jika modal belum ada
        if (confirm(message)) {
            onConfirm();
        } else if (onCancel) {
            onCancel();
        }
        return;
    }
    
    confirmCallback = onConfirm;
    messageEl.textContent = message;
    overlay.classList.add('active');
    
    // Focus ke tombol confirm
    if (confirmBtn) {
        setTimeout(() => confirmBtn.focus(), 100);
    }
}

function closeConfirmDialog() {
    const overlay = document.getElementById('confirmOverlay');
    if (overlay) {
        overlay.classList.remove('active');
    }
    confirmCallback = null;
}

function confirmAction() {
    if (confirmCallback && typeof confirmCallback === 'function') {
        confirmCallback();
    }
    closeConfirmDialog();
}

// Close saat tekan Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const confirmOverlay = document.getElementById('confirmOverlay');
        if (confirmOverlay && confirmOverlay.classList.contains('active')) {
            closeConfirmDialog();
        }
    }
});
