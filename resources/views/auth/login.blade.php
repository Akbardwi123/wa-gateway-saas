<x-guest-layout>
    {{-- Session Status --}}
    @if (session('status'))
        <div class="session-status">{{ session('status') }}</div>
    @endif

    <h2 style="font-size:22px;font-weight:800;margin-bottom:6px;">Masuk ke Akun Anda</h2>
    <p style="font-size:14px;color:var(--text-secondary);margin-bottom:28px;">Selamat datang kembali di WABlast!</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="form-group">
            <label class="form-label" for="email">Alamat Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
                class="form-input"
            >
            @error('email')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
            <div class="row-between" style="margin-bottom:8px;">
                <label class="form-label" for="password" style="margin-bottom:0;">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="auth-link">Lupa password?</a>
                @endif
            </div>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="form-input"
            >
            @error('password')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="form-group">
            <label class="form-check">
                <input type="checkbox" name="remember" id="remember_me">
                Ingat saya di perangkat ini
            </label>
        </div>

        <button type="submit" class="btn-submit">Masuk →</button>
    </form>

    @if (Route::has('register'))
        <div class="auth-divider">
            Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a>
        </div>
    @endif
</x-guest-layout>
