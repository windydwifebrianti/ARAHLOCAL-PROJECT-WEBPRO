<!-- Modal Chat Langsung (Simulasi Frontend) -->
<div class="modal fade" id="alChatModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
      <div class="modal-header bg-al-primary text-white border-0 py-3">
        <div class="d-flex align-items-center gap-3">
          <img id="alChatGuideAvatar" src="{{ asset('images/guides/guide-wayan.jpg') }}" alt="Guide" class="rounded-circle border border-2 border-white" style="width:42px;height:42px;object-fit:cover;">
          <div>
            <h6 id="alChatGuideName" class="mb-0 text-white">I Wayan Sudarma</h6>
            <div id="alChatGuideRegion" class="small text-white-50">Ubud &amp; Gianyar, Bali • &lt; 15 mnt</div>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <div class="alert alert-light border border-al py-2 px-3 small text-al-muted mb-2">
          <i class="bi bi-chat-dots me-1 text-al-primary"></i>
          Simulasi chat frontend (tanpa WhatsApp API / server real-time). Pesan tersimpan di browser Anda.
        </div>
        <div id="alChatMessagesBox" class="al-chat-messages mb-3"></div>
        <form id="alChatForm" class="d-flex gap-2">
          <input type="text" id="alChatInput" class="al-input" placeholder="Tulis pesan untuk pemandu..." required>
          <button type="submit" class="btn btn-al-primary px-3"><i class="bi bi-send-fill"></i></button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Pusat Bantuan & Pelaporan -->
<div class="modal fade" id="alSupportModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
      <div class="modal-header bg-al-cream border-bottom border-al">
        <h6 class="modal-title fw-bold text-al-primary"><i class="bi bi-headset me-2"></i><span data-i18n="nav.support">Pusat Bantuan &amp; Pelaporan</span></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="alSupportForm">
        <div class="modal-body p-4">
          <p class="small text-al-muted mb-3">Sampaikan pertanyaan terkait booking, permintaan rekomendasi pemandu, atau laporkan kendala layanan. Laporan Anda juga akan tampil pada panel Admin Dashboard.</p>
          <div class="mb-3">
            <label class="al-label" for="alSupportCategory">Kategori</label>
            <select id="alSupportCategory" class="al-select">
              <option value="Bantuan Booking">Bantuan Booking &amp; Jadwal</option>
              <option value="Rekomendasi Pemandu">Rekomendasi Pemandu Khusus</option>
              <option value="Bantuan Refund">Pembatalan &amp; Simulasi Refund</option>
              <option value="Pelanggaran Layanan">Pelaporan Pelanggaran / Keluhan</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="al-label" for="alSupportSubject">Subjek / Pihak Terkait</label>
            <input type="text" id="alSupportSubject" class="al-input" placeholder="Contoh: Pertanyaan jadwal Ubud / ID Booking..." required>
          </div>
          <div class="mb-2">
            <label class="al-label" for="alSupportDesc">Deskripsi Detail</label>
            <textarea id="alSupportDesc" rows="3" class="al-textarea" placeholder="Ceritakan kendala atau kebutuhan Anda..." required></textarea>
          </div>
        </div>
        <div class="modal-footer border-top border-al bg-al-cream-soft">
          <button type="button" class="btn btn-al-cream btn-sm" data-bs-dismiss="modal" data-i18n="common.cancel">Batal</button>
          <button type="submit" class="btn btn-al-primary btn-sm" data-i18n="common.submit">Kirim Laporan</button>
        </div>
      </form>
    </div>
  </div>
</div>
