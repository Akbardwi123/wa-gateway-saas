<!-- ─── FAQ ─── -->
<section id="faq">
    <div class="container">
        <div class="section-header reveal">
            <div class="section-tag">FAQ</div>
            <h2 class="section-title">Pertanyaan yang Sering Ditanyakan</h2>
        </div>
        <div class="faq-list">
            <div class="faq-item reveal">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Apakah WABlast menggunakan WhatsApp Business API resmi?
                    <span class="faq-arrow">+</span>
                </button>
                <div class="faq-a">
                    <div class="faq-a-inner">WABlast menggunakan integrasi berbasis WhatsApp Web (melalui library Baileys). Ini berarti Anda cukup scan QR code dari nomor WhatsApp biasa atau Business, tanpa memerlukan approval Meta atau biaya per-pesan dari BSP resmi.</div>
                </div>
            </div>
            <div class="faq-item reveal">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Berapa lama proses setup sampai bisa kirim pesan?
                    <span class="faq-arrow">+</span>
                </button>
                <div class="faq-a">
                    <div class="faq-a-inner">Kurang dari 5 menit! Daftar → scan QR code → generate API Key → kirim pesan pertama. Tidak ada konfigurasi server yang rumit.</div>
                </div>
            </div>
            <div class="faq-item reveal">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Apakah nomor WhatsApp saya aman digunakan?
                    <span class="faq-arrow">+</span>
                </button>
                <div class="faq-a">
                    <div class="faq-a-inner">Session WhatsApp Anda disimpan secara terenkripsi di server. Kami tidak menyimpan private key Signal Protocol Anda dalam plain text. Anda juga bisa disconnect device kapan saja dari dashboard.</div>
                </div>
            </div>
            <div class="faq-item reveal">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Bisa digunakan untuk blast ke banyak nomor sekaligus?
                    <span class="faq-arrow">+</span>
                </button>
                <div class="faq-a">
                    <div class="faq-a-inner">Ya! Anda bisa mengirim ke banyak nomor dengan memanggil API berulang kali secara programatis. Gunakan queue/job di aplikasi Anda untuk pengiriman massal agar tidak terlalu cepat dan menghindari pembatasan dari WhatsApp.</div>
                </div>
            </div>
            <div class="faq-item reveal">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Bagaimana jika nomor WhatsApp saya terputus?
                    <span class="faq-arrow">+</span>
                </button>
                <div class="faq-a">
                    <div class="faq-a-inner">Sistem kami otomatis mendeteksi koneksi yang terputus dan mencoba reconnect. Jika gagal, Anda akan perlu scan ulang QR code dari dashboard. Anda juga akan mendapat notifikasi status device secara realtime.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── CTA ─── -->
<section id="cta">
    <div class="container">
        <div class="cta-box reveal">
            <h2 class="cta-title">Siap Otomasi WhatsApp<br>Bisnis Anda?</h2>
            <p class="cta-sub">Bergabunglah dan mulai kirim pesan WhatsApp via API hari ini. Gratis selamanya untuk paket dasar.</p>
            <div class="hero-cta" style="justify-content:center;">
                <a href="{{ route('register') }}" class="btn-primary" style="font-size:17px;padding:16px 40px;">
                    🚀 Mulai Gratis Sekarang
                </a>
                <a href="#fitur" class="btn-outline" style="font-size:17px;padding:16px 28px;">Pelajari Fitur</a>
            </div>
        </div>
    </div>
</section>
