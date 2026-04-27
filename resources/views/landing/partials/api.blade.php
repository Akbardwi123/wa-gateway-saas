<!-- ─── API ─── -->
<section id="api">
    <div class="container">
        <div class="api-layout">
            <div class="reveal">
                <div class="section-tag">Developer-First</div>
                <h2 class="section-title" style="text-align:left;margin-bottom:12px;">API yang Didesain<br>untuk Developer</h2>
                <p style="color:var(--text-secondary);font-size:16px;">Dokumentasi jelas, response konsisten, dan error message yang informatif. Kami tahu waktu Anda berharga.</p>
                <div class="api-points">
                    <div class="api-point">
                        <div class="api-point-check">✓</div>
                        <div class="api-point-text">
                            <strong>Response JSON yang Konsisten</strong>
                            <span>Selalu ada field `success`, `message`, dan `data`. Mudah di-parse di language apapun.</span>
                        </div>
                    </div>
                    <div class="api-point">
                        <div class="api-point-check">✓</div>
                        <div class="api-point-text">
                            <strong>Autentikasi via Header</strong>
                            <span>Cukup sertakan `X-API-Key` di header. Tidak ada OAuth yang rumit.</span>
                        </div>
                    </div>
                    <div class="api-point">
                        <div class="api-point-check">✓</div>
                        <div class="api-point-text">
                            <strong>Rate Limit Headers</strong>
                            <span>Setiap response menyertakan `X-RateLimit-Remaining` agar Anda tahu kapasitas tersisa.</span>
                        </div>
                    </div>
                    <div class="api-point">
                        <div class="api-point-check">✓</div>
                        <div class="api-point-text">
                            <strong>Support PHP, Python, Node.js, Go</strong>
                            <span>Gunakan library HTTP favorit Anda. WABlast bekerja dengan semua bahasa pemrograman.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-preview reveal" style="max-width:100%;animation:none;">
                <div class="preview-bar">
                    <div class="preview-dots">
                        <div class="preview-dot dot-red"></div>
                        <div class="preview-dot dot-yellow"></div>
                        <div class="preview-dot dot-green"></div>
                    </div>
                    <span class="preview-title">PHP — contoh integrasi</span>
                </div>
                <div class="preview-code" style="font-size:12px;">
<span class="c-comment">// Kirim notifikasi order dari Laravel</span>
<span class="c-key">Http</span>::withHeaders([
  <span class="c-string">'X-API-Key'</span> => <span class="c-value">config</span>(<span class="c-string">'services.wablast.key'</span>),
  <span class="c-string">'Content-Type'</span> => <span class="c-string">'application/json'</span>,
])->post(<span class="c-url">'https://api.wablast.id/api/send-message'</span>, [
  <span class="c-string">'phone'</span>   => <span class="c-value">$order</span>-><span class="c-key">phone</span>,
  <span class="c-string">'message'</span> => <span class="c-string">"Halo {$order->name}! "</span>.
             <span class="c-string">"Pesanan #{$order->id} telah dikirim 🚚"</span>,
]);
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── Integrasi ─── -->
<section id="integrasi" style="padding:80px 0;background:linear-gradient(180deg,transparent,rgba(37,211,102,0.02),transparent)">
    <div class="container">
        <div class="section-header reveal">
            <div class="section-tag">Integrasi</div>
            <h2 class="section-title">Cocok dengan Stack Anda</h2>
            <p class="section-sub">WABlast bekerja dengan semua bahasa pemrograman dan framework favorit Anda.</p>
        </div>
        <div class="integrations-wrap reveal">
            <div class="integration-item"><div class="integration-icon">🐘</div><div class="integration-name">PHP</div></div>
            <div class="integration-item"><div class="integration-icon">🟥</div><div class="integration-name">Laravel</div></div>
            <div class="integration-item"><div class="integration-icon">🟢</div><div class="integration-name">Node.js</div></div>
            <div class="integration-item"><div class="integration-icon">🐍</div><div class="integration-name">Python</div></div>
            <div class="integration-item"><div class="integration-icon">🔷</div><div class="integration-name">Go</div></div>
            <div class="integration-item"><div class="integration-icon">🛒</div><div class="integration-name">WooCommerce</div></div>
            <div class="integration-item"><div class="integration-icon">📝</div><div class="integration-name">WordPress</div></div>
            <div class="integration-item"><div class="integration-icon">📋</div><div class="integration-name">Google Form</div></div>
            <div class="integration-item"><div class="integration-icon">⚡</div><div class="integration-name">Zapier</div></div>
        </div>
    </div>
</section>
