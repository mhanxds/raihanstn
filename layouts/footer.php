    </main>
</div>

<!-- Confirmation Modal -->
<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-modal">
        <h3 class="confirm-title">Konfirmasi</h3>
        <p class="confirm-message" id="confirmMessage"></p>
        <div class="confirm-actions">
            <button class="btn btn-cancel" onclick="closeConfirmDialog()">Batal</button>
            <button class="btn btn-confirm" id="confirmBtn" onclick="confirmAction()">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

<script src="<?= $rootPath ?>assets/js/script.js"></script>
</body>
</html>
