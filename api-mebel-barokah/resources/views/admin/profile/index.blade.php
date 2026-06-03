@extends('layouts.app')

@section('title', 'Admin Profile')
@section('breadcrumb-parent', 'Settings')
@section('breadcrumb', 'Admin Profile')

@push('styles')
<style>
    .profile-header-card {
        padding: 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    
    .profile-info {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }
    
    .profile-avatar-wrapper {
        position: relative;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--bg-page);
        border: 2px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    
    .profile-avatar-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .profile-avatar-wrapper svg {
        color: var(--text-muted);
    }
    
    .camera-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 28px;
        height: 28px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-sub);
        cursor: pointer;
        box-shadow: var(--shadow-sm);
    }
    
    .camera-btn:hover {
        background: var(--bg-page);
    }

    .profile-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-h);
        margin-bottom: 0.2rem;
    }
    
    .profile-role {
        font-size: 0.9rem;
        color: var(--amber-600);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .profile-status {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.8rem;
        color: var(--text-sub);
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.2rem 0.6rem;
        background: var(--green-100);
        color: var(--green-800);
        border-radius: 20px;
        font-weight: 600;
    }
    
    .status-dot {
        width: 6px;
        height: 6px;
        background: var(--green-600);
        border-radius: 50%;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 992px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }
    }

    .card-section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-h);
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border);
    }

    .card-section-title svg {
        color: var(--text-muted);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
    }

    /* Switch toggle */
    .switch-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.25rem;
    }
    
    .switch-text h4 {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-h);
        margin-bottom: 0.2rem;
    }
    
    .switch-text p {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: var(--border-dark);
        transition: .4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked + .slider {
        background-color: var(--green-800);
    }

    input:checked + .slider:before {
        transform: translateX(20px);
    }

</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">{{ __('profile.title') }}</h1>
        <p class="page-subtitle">{{ __('profile.subtitle') }}</p>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger" style="margin-bottom:1rem; padding:1rem; background:var(--red-100); color:var(--red-800); border-radius:var(--radius-md)">
    {{ $errors->first() }}
</div>
@endif

<form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
    @csrf @method('PATCH')
    
    <div class="card profile-header-card">
        <div class="profile-info">
            <div style="position: relative">
                <div class="profile-avatar-wrapper">
                    @if($user->foto_profil)
                        <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Avatar" id="avatarPreview">
                    @else
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <img src="" id="avatarPreview" style="display:none; position:absolute; inset:0">
                    @endif
                </div>
                <label for="fotoUpload" class="camera-btn" title="Ubah Foto">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                </label>
                <input type="file" name="foto_profil" id="fotoUpload" style="display:none" accept="image/*" onchange="previewImage(this)">
            </div>
            
            <div>
                <h2 class="profile-name">{{ $user->nama_lengkap ?? 'Admin User' }}</h2>
                <div class="profile-role">{{ __('profile.role') }}</div>
                <div class="profile-status">
                    <span class="status-badge"><span class="status-dot"></span> {{ __('profile.active') }}</span>
                    <span>{{ __('profile.location') }}</span>
                </div>
            </div>
        </div>
        
        <button type="button" class="btn-secondary" style="border-radius:20px; font-weight:600; padding:.6rem 1.25rem" onclick="document.getElementById('profileForm').submit()">
            {{ __('profile.edit_public_profile') }}
        </button>
    </div>

    <div class="profile-grid">
        {{-- Personal Information --}}
        <div class="card" style="padding: 1.5rem">
            <div class="card-section-title">
                {{ __('profile.personal_info') }}
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            
            <div class="form-row">
                <div class="form-group" style="margin:0">
                    <label class="form-label">{{ __('profile.full_name') }}</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $user->nama_lengkap) }}">
                </div>
                <div class="form-group" style="margin:0">
                    <label class="form-label">{{ __('profile.phone_number') }}</label>
                    <input type="text" name="no_whatsapp" class="form-control" value="{{ old('no_whatsapp', $user->no_whatsapp) }}">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">{{ __('profile.email_address') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
            </div>
            
            <div class="form-group">
                <label class="form-label">{{ __('profile.bio') }}</label>
                <textarea name="bio" class="form-control" rows="3">{{ old('bio', $user->bio) }}</textarea>
            </div>
            
            <div style="display:flex; justify-content:flex-end; margin-top:1.5rem">
                <button type="submit" class="btn-primary" style="padding:.6rem 1.5rem; border-radius:20px">{{ __('profile.save_changes') }}</button>
            </div>
        </div>

        {{-- Right Column --}}
        <div>
            {{-- Preferences --}}
            <div class="card" style="padding: 1.5rem; margin-bottom: 1.5rem">
                <div class="card-section-title">
                    {{ __('profile.preferences') }}
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
                </div>
                
                <div class="form-group" style="margin-bottom: 2rem">
                    <label class="form-label">{{ __('profile.interface_language') }}</label>
                    <select name="pref_language" class="form-control" style="background-color: var(--bg-page)" onchange="this.form.submit()">
                        <option value="en" {{ $user->pref_language === 'en' ? 'selected' : '' }}>English (US)</option>
                        <option value="id" {{ $user->pref_language === 'id' ? 'selected' : '' }}>Bahasa Indonesia</option>
                    </select>
                </div>
                
                <h4 style="font-size:.9rem; font-weight:700; color:var(--text-h); margin-bottom:1rem">{{ __('profile.notifications') }}</h4>
                
                <div class="switch-wrap">
                    <div class="switch-text">
                        <h4>{{ __('profile.email_alerts') }}</h4>
                        <p>{{ __('profile.email_alerts_desc') }}</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="pref_email_alerts" value="1" {{ $user->pref_email_alerts ? 'checked' : '' }} onchange="this.form.submit()">
                        <span class="slider"></span>
                    </label>
                </div>
                
                <div class="switch-wrap" style="margin-bottom:0">
                    <div class="switch-text">
                        <h4>{{ __('profile.push_notifications') }}</h4>
                        <p>{{ __('profile.push_notifications_desc') }}</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="pref_push_notif" value="1" {{ $user->pref_push_notif ? 'checked' : '' }} onchange="this.form.submit()">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
</form>

            {{-- Security Settings --}}
            <div class="card" style="padding: 1.5rem">
                <div class="card-section-title">
                    {{ __('profile.security_settings') }}
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                
                <form action="{{ route('admin.profile.updatePassword') }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="form-group">
                        <label class="form-label">{{ __('profile.current_password') }}</label>
                        <input type="password" name="current_password" class="form-control" placeholder="••••••••" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">{{ __('profile.new_password') }}</label>
                        <input type="password" name="new_password" class="form-control" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" style="background:none; border:none; color:var(--text-h); font-weight:600; font-size:.85rem; cursor:pointer; padding:0; margin-top:.5rem">
                        {{ __('profile.update_password') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('avatarPreview');
            img.src = e.target.result;
            img.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
