<x-guest-layout>
    <h2 style="font-size:22px;font-weight:800;margin-bottom:6px;">Lupa Password?</h2>
    <p style="font-size:14px;color:var(--text-secondary);margin-bottom:28px;">
        Masukkan email Anda dan kami akan mengirimkan link untuk membuat password baru.
    </p>

    @if (session('status'))
        <div class="session-status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Alamat Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                placeholder="nama@email.com"
                class="form-input"
            >
            @error('email')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-submit">Kirim Link Reset Password →</button>
    </form>

    <div class="auth-divider">
        <a href="{{ route('login') }}">← Kembali ke halaman masuk</a>
    </div>
</x-guest-layout>
