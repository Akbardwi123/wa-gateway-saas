<div class="card" style="border-color: rgba(239, 68, 68, 0.2);">
    <div class="card-header" style="border-bottom-color: rgba(239, 68, 68, 0.15);">
        <div>
            <div class="card-title" style="color: var(--danger);">
                <span style="margin-right: 8px;">⚠️</span> Hapus Akun
            </div>
            <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
                Setelah akun dihapus, semua data akan hilang secara permanen dan tidak dapat dipulihkan.
            </div>
        </div>
    </div>
    <div class="card-body">

        <div class="alert alert-error" style="margin-bottom: 20px;">
            <span>🚨</span>
            <span>Tindakan ini tidak dapat dibatalkan. Seluruh perangkat, pesan, dan API key Anda akan dihapus.</span>
        </div>

        <button
            type="button"
            class="btn btn-danger"
            onclick="document.getElementById('delete-account-modal').style.display = 'flex'"
        >
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                <path d="M10 11v6M14 11v6"/>
                <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
            </svg>
            Hapus Akun Saya
        </button>

    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="delete-account-modal" style="
    display: none;
    position: fixed; inset: 0; z-index: 100;
    align-items: center; justify-content: center;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(4px);
" onclick="if(event.target===this) this.style.display='none'">
    <div style="
        background: var(--bg-card);
        border: 1px solid rgba(239, 68, 68, 0.3);
        border-radius: 16px;
        padding: 32px;
        max-width: 440px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.5);
    ">
        <div style="font-size: 32px; text-align: center; margin-bottom: 16px;">🗑️</div>
        <h3 style="font-size: 18px; font-weight: 700; color: var(--text-primary); text-align: center; margin-bottom: 8px;">
            Hapus Akun Secara Permanen?
        </h3>
        <p style="font-size: 13px; color: var(--text-muted); text-align: center; margin-bottom: 24px; line-height: 1.6;">
            Semua data termasuk perangkat, pesan, dan API key akan dihapus. Masukkan password untuk konfirmasi.
        </p>

        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <div class="form-group">
                <label class="form-label" for="delete_password">Password</label>
                <input
                    id="delete_password"
                    name="password"
                    type="password"
                    class="form-input"
                    placeholder="Masukkan password Anda"
                    required
                >
                @error('password', 'userDeletion')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button
                    type="button"
                    class="btn btn-secondary"
                    style="flex: 1;"
                    onclick="document.getElementById('delete-account-modal').style.display='none'"
                >
                    Batal
                </button>
                <button type="submit" class="btn btn-danger" style="flex: 1;">
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Auto-open modal if there were validation errors --}}
@if ($errors->userDeletion->isNotEmpty())
<script>
    document.getElementById('delete-account-modal').style.display = 'flex';
</script>
@endif
