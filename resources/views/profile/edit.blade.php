@extends('layouts.app')
@section('title', 'Profile')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Profile</h1>
        <p class="page-subtitle">Kelola informasi akun dan keamanan Anda</p>
    </div>
</div>

{{-- Success Alerts --}}
@if (session('status') === 'profile-updated')
    <div class="alert alert-success" id="profile-alert">
        <span>✅</span>
        <span>Profil berhasil diperbarui.</span>
    </div>
@endif
@if (session('status') === 'password-updated')
    <div class="alert alert-success" id="password-alert">
        <span>✅</span>
        <span>Password berhasil diperbarui.</span>
    </div>
@endif

<div style="display: grid; gap: 24px; max-width: 760px;">

    {{-- Profile Info --}}
    @include('profile.partials.update-profile-information-form')

    {{-- Update Password --}}
    @include('profile.partials.update-password-form')

    {{-- Delete Account --}}
    @include('profile.partials.delete-user-form')

</div>

<script>
    // Auto-dismiss alerts after 3 seconds
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 3000);
</script>

@endsection
