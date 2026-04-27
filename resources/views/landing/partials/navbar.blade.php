<!-- ─── Navbar ─── -->
<nav>
    <div class="nav-inner">
        <a href="/" class="logo">
            <div class="logo-icon">💬</div>
            WA<span>Blast</span>
        </a>
        <div class="nav-links">
            <a href="#fitur" class="nav-link">Fitur</a>
            <a href="#cara-kerja" class="nav-link">Cara Kerja</a>
            <a href="#api" class="nav-link">API</a>
            <a href="#harga" class="nav-link">Harga</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn-nav">Dashboard →</a>
            @else
                <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                <a href="{{ route('register') }}" class="btn-nav">Mulai Gratis →</a>
            @endauth
        </div>
        <button class="hamburger" onclick="toggleMobileNav()" aria-label="Menu">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>
</nav>

<!-- Mobile Nav -->
<div class="nav-mobile-overlay" id="nav-overlay" onclick="toggleMobileNav()"></div>
<div class="nav-mobile" id="nav-mobile">
    <button class="nav-mobile-close" onclick="toggleMobileNav()">✕</button>
    <a href="#fitur" onclick="toggleMobileNav()">Fitur</a>
    <a href="#cara-kerja" onclick="toggleMobileNav()">Cara Kerja</a>
    <a href="#api" onclick="toggleMobileNav()">API</a>
    <a href="#harga" onclick="toggleMobileNav()">Harga</a>
    <a href="#faq" onclick="toggleMobileNav()">FAQ</a>
    <hr style="border:none;border-top:1px solid var(--border);margin:8px 0">
    @auth
        <a href="{{ route('dashboard') }}" style="color:var(--wa-green);font-weight:700">Dashboard →</a>
    @else
        <a href="{{ route('login') }}">Masuk</a>
        <a href="{{ route('register') }}" style="background:var(--wa-green);color:#000;font-weight:700;text-align:center;border-radius:10px">Mulai Gratis</a>
    @endauth
</div>
