<!-- Modal Pembatalan Booking (dipakai halaman riwayat & detail) -->
<div class="modal fade" id="bkCancelModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-danger text-white">
        <h6 class="modal-title fw-bold text-white"><i class="bi bi-x-circle me-2"></i>Batalkan Booking</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4">
        <p class="small text-al-muted mb-2">Anda akan membatalkan booking <strong id="bkCancelCode"></strong>.</p>

        <div id="bkCancelPolicyBox" class="p-3 rounded-3 bg-al-cream small mb-3">
          <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memeriksa kebijakan refund...
        </div>

        <label class="al-label" for="bkCancelReason">Alasan Pembatalan (opsional)</label>
        <textarea id="bkCancelReason" rows="2" maxlength="255" class="al-textarea" placeholder="Contoh: Perubahan jadwal penerbangan..."></textarea>

        <div id="bkCancelError" class="alert alert-danger small py-2 mt-3 mb-0 d-none" role="alert"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-al-cream btn-sm" data-bs-dismiss="modal">Kembali</button>
        <button type="button" id="bkConfirmCancelBtn" class="btn btn-danger btn-sm" disabled>Ya, Batalkan Booking</button>
      </div>
    </div>
  </div>
</div>
