<!-- ─── Hero ─── -->
<section id="hero">
    <div class="container">
        <div class="hero-inner">
            <div class="hero-badge">
                <div class="hero-badge-dot"></div>
                Platform WA Gateway #1 untuk Bisnis Indonesia
            </div>

            <h1 class="hero-title">
                Kirim Pesan WhatsApp<br>
                <span class="green">Otomatis & Massal</span><br>
                Lewat API
            </h1>

            <p class="hero-subtitle">
                Integrasikan WhatsApp ke sistem Anda dalam hitungan menit. Kirim notifikasi, OTP, promosi, dan pesan transaksional langsung dari kode Anda.
            </p>

            <div class="hero-cta">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">
                        🚀 Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary">
                        🚀 Mulai Gratis Sekarang
                    </a>
                    <a href="#cara-kerja" class="btn-outline">Lihat Cara Kerja</a>
                @endauth
            </div>

            <!-- API Preview -->
            <div class="hero-preview">
                <div class="preview-bar">
                    <div class="preview-dots">
                        <div class="preview-dot dot-red"></div>
                        <div class="preview-dot dot-yellow"></div>
                        <div class="preview-dot dot-green"></div>
                    </div>
                    <span class="preview-title">terminal — kirim pesan via API</span>
                </div>
                <div class="preview-code">
<span class="c-comment"># Kirim pesan WhatsApp dengan 3 baris curl</span>
<span class="c-method">curl</span> -X POST <span class="c-url">https://api.wablast.id/api/send-message</span> \
  -H <span class="c-string">"X-API-Key: wag_xxxxxxxxxxxx"</span> \
  -H <span class="c-string">"Content-Type: application/json"</span> \
  -d <span class="c-string">'{"phone": "6281234567890", "message": "Halo! Pesanan Anda telah dikonfirmasi 🎉"}'</span>

<span class="c-comment"># Response:</span>
{
  <span class="c-key">"success"</span>: <span class="c-success">true</span>,
  <span class="c-key">"message"</span>: <span class="c-string">"Pesan sedang dikirim!"</span>,
  <span class="c-key">"data"</span>: { <span class="c-key">"id"</span>: <span class="c-value">42</span>, <span class="c-key">"status"</span>: <span class="c-string">"sent"</span> }
}
                </div>
            </div>

            <!-- Stats -->
            <div class="stats">
                <div class="stat">
                    <div class="stat-number">99.9%</div>
                    <div class="stat-label">Uptime Server</div>
                </div>
                <div class="stat">
                    <div class="stat-number">&lt;2s</div>
                    <div class="stat-label">Rata-rata pengiriman</div>
                </div>
                <div class="stat">
                    <div class="stat-number">Multi</div>
                    <div class="stat-label">Device support</div>
                </div>
            </div>
        </div>
    </div>
</section>
