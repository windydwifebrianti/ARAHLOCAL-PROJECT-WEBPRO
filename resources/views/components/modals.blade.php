<!-- Modal Chat Langsung (Simulasi Frontend) -->
<div class="modal fade" id="alChatModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
      <div class="modal-header bg-al-primary text-white border-0 py-3">
        <div class="d-flex align-items-center gap-3">
          <img id="alChatGuideAvatar" src="https://randomuser.me/api/portraits/men/32.jpg" alt="Guide" class="rounded-circle border border-2 border-white" style="width:42px;height:42px;object-fit:cover;">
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

<!-- Modal Pusat Bantuan & Pelaporan -->
<div
    class="modal fade"
    id="alSupportModal"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

            <!-- Header -->
            <div class="modal-header bg-al-cream border-bottom border-al">

                <h6 class="modal-title fw-bold text-al-primary">

                    <i class="bi bi-headset me-2"></i>
                    Pusat Bantuan & Pelaporan

                </h6>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>

            <!-- Form Support Ticket -->
            <form
                id="alServerSupportForm"
                method="POST"
                action="{{ route('support-tickets.store') }}"
            >

                @csrf

                <div class="modal-body p-4">

                    <!-- Success Message -->
                    @if (session('support_ticket_success'))

                        <div
                            id="alSupportSuccess"
                            class="alert alert-success small"
                        >

                            {{ session('support_ticket_success') }}

                        </div>

                    @endif

                    <!-- Validation Errors -->
                    @if ($errors->hasAny(['category', 'subject', 'description']))

                        <div
                            id="alSupportErrors"
                            class="alert alert-danger small"
                        >

                            <strong>Laporan gagal dikirim:</strong>

                            <ul class="mb-0 mt-2">

                                @foreach ($errors->getBag('default')->get('category') as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                                @foreach ($errors->getBag('default')->get('subject') as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                                @foreach ($errors->getBag('default')->get('description') as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <p class="small text-al-muted mb-3">

                        Sampaikan pertanyaan terkait booking,
                        permintaan rekomendasi pemandu, atau
                        laporkan kendala layanan ARAHLOCAL.

                    </p>

                    <!-- Category -->
                    <div class="mb-3">

                        <label
                            class="al-label"
                            for="alServerSupportCategory"
                        >
                            Kategori
                        </label>

                        <select
                            id="alServerSupportCategory"
                            name="category"
                            class="al-select"
                            required
                        >

                            <option value="">
                                Pilih kategori laporan
                            </option>

                            <option
                                value="Bantuan Booking"
                                @selected(old('category') === 'Bantuan Booking')
                            >
                                Bantuan Booking & Jadwal
                            </option>

                            <option
                                value="Rekomendasi Pemandu"
                                @selected(old('category') === 'Rekomendasi Pemandu')
                            >
                                Rekomendasi Pemandu
                            </option>

                            <option
                                value="Bantuan Refund"
                                @selected(old('category') === 'Bantuan Refund')
                            >
                                Pembatalan & Refund
                            </option>

                            <option
                                value="Pelanggaran Layanan"
                                @selected(old('category') === 'Pelanggaran Layanan')
                            >
                                Pelaporan Pelanggaran / Keluhan
                            </option>

                        </select>

                    </div>

                    <!-- Subject -->
                    <div class="mb-3">

                        <label
                            class="al-label"
                            for="alServerSupportSubject"
                        >
                            Subjek Laporan
                        </label>

                        <input
                            type="text"
                            id="alServerSupportSubject"
                            name="subject"
                            class="al-input"
                            maxlength="150"
                            value="{{ old('subject') }}"
                            placeholder="Contoh: Pertanyaan jadwal Ubud"
                            required
                        >

                    </div>

                    <!-- Description -->
                    <div class="mb-2">

                        <label
                            class="al-label"
                            for="alServerSupportDesc"
                        >
                            Deskripsi Detail
                        </label>

                        <textarea
                            id="alServerSupportDesc"
                            name="description"
                            rows="4"
                            maxlength="3000"
                            class="al-textarea"
                            placeholder="Ceritakan kendala atau kebutuhan Anda..."
                            required
                        >{{ old('description') }}</textarea>

                    </div>

                </div>

                <!-- Footer -->
                <div class="modal-footer border-top border-al bg-al-cream-soft">

                    <button
                        type="button"
                        class="btn btn-al-cream btn-sm"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn btn-al-primary btn-sm"
                    >

                        <i class="bi bi-send me-1"></i>
                        Kirim Laporan

                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

