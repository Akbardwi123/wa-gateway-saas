<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">
                <span style="margin-right: 8px;">🔒</span> Ubah Password
            </div>
            <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
                Gunakan password yang panjang dan acak agar akun tetap aman.
            </div>
        </div>
    </div>
    <div class="card-body">

        <form method="post" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            {{-- Current Password --}}
            <div class="form-group">
                <label class="form-label" for="update_password_current_password">Password Saat Ini</label>
                <input
                    id="update_password_current_password"
                    name="current_password"
                    type="password"
                    class="form-input"
                    autocomplete="current-password"
                    placeholder="••••••••"
                >
                @error('current_password', 'updatePassword')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- New Password --}}
            <div class="form-group">
                <label class="form-label" for="update_password_password">Password Baru</label>
                <input
                    id="update_password_password"
                    name="password"
                    type="password"
                    class="form-input"
                    autocomplete="new-password"
                    placeholder="••••••••"
                >
                @error('password', 'updatePassword')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="form-group">
                <label class="form-label" for="update_password_password_confirmation">Konfirmasi Password Baru</label>
                <input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="form-input"
                    autocomplete="new-password"
                    placeholder="••••••••"
                >
                @error('password_confirmation', 'updatePassword')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0110 0v4"/>
                </svg>
                Perbarui Password
            </button>
        </form>

    </div>
</div>
