<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">
                <span style="margin-right: 8px;">👤</span> Informasi Profil
            </div>
            <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
                Perbarui nama dan alamat email akun Anda.
            </div>
        </div>
    </div>
    <div class="card-body">

        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            {{-- Avatar Preview --}}
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 28px; padding: 16px; background: var(--bg-dark); border-radius: 12px;">
                <div style="
                    width: 60px; height: 60px; border-radius: 16px;
                    background: linear-gradient(135deg, var(--primary), var(--info));
                    display: flex; align-items: center; justify-content: center;
                    font-weight: 700; font-size: 22px; color: white; flex-shrink: 0;
                ">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div>
                    <div style="font-weight: 600; color: var(--text-primary); font-size: 15px;">{{ Auth::user()->name }}</div>
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">{{ Auth::user()->email }}</div>
                </div>
            </div>

            {{-- Name --}}
            <div class="form-group">
                <label class="form-label" for="name">Nama</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="form-input"
                    value="{{ old('name', $user->name) }}"
                    required
                    autofocus
                    autocomplete="name"
                >
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="form-input"
                    value="{{ old('email', $user->email) }}"
                    required
                    autocomplete="username"
                >
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="alert alert-info" style="margin-top: 12px; margin-bottom: 0;">
                        <span>ℹ️</span>
                        <div>
                            Email Anda belum diverifikasi.
                            <form id="send-verification" method="post" action="{{ route('verification.send') }}" style="display: inline;">
                                @csrf
                                <button type="submit" style="background: none; border: none; cursor: pointer; color: var(--info); text-decoration: underline; font-size: 13px; padding: 0;">
                                    Kirim ulang email verifikasi
                                </button>
                            </form>
                        </div>
                    </div>
                    @if (session('status') === 'verification-link-sent')
                        <div class="alert alert-success" style="margin-top: 8px; margin-bottom: 0;">
                            <span>✅</span> Link verifikasi telah dikirim ke email Anda.
                        </div>
                    @endif
                @endif
            </div>

            <button type="submit" class="btn btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                Simpan Perubahan
            </button>
        </form>

    </div>
</div>
