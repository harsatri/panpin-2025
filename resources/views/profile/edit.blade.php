@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<style>
    /* === Global Container === */
    .profile-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 2rem 1rem;
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header {
        font-size: 1.75rem;
        font-weight: 800;
        color: #07031A;
        margin-bottom: 1.75rem;
    }

    /* === Layout Grid === */
    .profile-main {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 2rem;
    }

    /* === Sidebar === */
    .profile-sidebar {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #5DA7DB, #E6E6E6 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #07031A;
        font-size: 2.5rem;
        margin: 0 auto 1rem;
    }

    .profile-name {
        text-align: center;
        font-weight: 700;
        font-size: 1.1rem;
        color: #07031A;
    }

    .profile-role {
        display: block;
        text-align: center;
        margin: 0.5rem auto 1.5rem;
        padding: 0.25rem 0.75rem;
        border-radius: 999px;
        background-color: #5DA7DB;
        color: #E6E6E6;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        width: fit-content;
    }

    .profile-stats {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        font-size: 0.85rem;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 0.75rem;
        background-color: #f9fafb;
        border-radius: 0.5rem;
    }

    .stat-icon {
        color: #1A2A40;
        font-size: 1.1rem;
    }

    .stat-label {
        color: #6b7280;
        font-weight: 500;
        font-size: 0.75rem;
    }

    .stat-value {
        color: #111827;
        font-weight: 600;
    }

    /* === Form Card === */
    .profile-form-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .section-title {
        font-weight: 700;
        font-size: 1rem;
        color: #07031A;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-title::before {
        content: '';
        width: 4px;
        height: 16px;
        background: #1A2A40;
        border-radius: 4px;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        font-size: 0.85rem;
        color: #374151;
        margin-bottom: 0.4rem;
    }

    .form-input {
        width: 100%;
        padding: 0.7rem 0.9rem;
        border-radius: 0.5rem;
        border: 1px solid #d1d5db;
        background: #f9fafb;
        transition: all 0.2s ease;
        font-size: 0.9rem;
        color: #111827;
    }

    .form-input:focus {
        border-color: #1A2A40;
        background: #ffffff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(79,138,139,0.1);
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.25rem;
    }

    .divider {
        margin: 1.75rem 0;
        height: 1px;
        background: #e5e7eb;
    }

    /* === Password Section === */
    .password-section {
        background: #f9fafb;
        border: 1px dashed #1A2A40;
        border-radius: 0.75rem;
        padding: 1.25rem;
    }

    .password-note {
        background-color: #FBD46D;
        color: #07031A;
        font-size: 0.8rem;
        padding: 0.6rem 0.8rem;
        border-radius: 0.5rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    /* === Buttons === */
    .btn-group {
        display: flex;
        justify-content: center;
        align-items: center;     
        gap: 1rem;
        margin-top: 1.75rem;
        width: 100%; 
    }

    .btn {
         flex: none;
        padding: 0.75rem 2.2rem;
        min-width: 110px;
        border-radius: 0.5rem;
        font-weight: 700;
        text-transform: uppercase;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        text-align: center;
    }

    .btn-primary {
        background: #5DA7DB;
        color: #ffffff;
    }

    .btn-primary:hover {
        background: #1A2A40;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #111827;
        border: 1px solid #d1d5db;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
    }

    /* === Error === */
    .error-message {
        color: #dc2626;
        font-size: 0.75rem;
        margin-top: 0.25rem;
        font-weight: 500;
    }

    /* === Responsive === */
    @media (max-width: 968px) {
        .profile-main {
            grid-template-columns: 1fr;
        }
        .form-row {
            grid-template-columns: 1fr;
        }
        .btn-group {
            flex-direction: column;
        }
    }
</style>

<div class="profile-container">
    <div class="profile-main">
        <!-- Sidebar -->
        <div class="profile-sidebar">
            <div class="profile-avatar">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                @else
                    👤
                @endif
            </div>
            <h2 class="profile-name">{{ $user->name }}</h2>
            <span class="profile-role">{{ ucfirst($user->peran) }}</span>

            <div class="profile-stats">
                <div class="stat-item">
                    <div class="stat-icon">👤</div>
                    <div>
                        <div class="stat-label">Username</div>
                        <div class="stat-value">{{ $user->username }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">📧</div>
                    <div>
                        <div class="stat-label">Email</div>
                        <div class="stat-value">{{ $user->email }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">📅</div>
                    <div>
                        <div class="stat-label">Member Sejak</div>
                        <div class="stat-value">{{ $user->created_at->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
            <form action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" style="margin-top:1rem;">
                @csrf
                <div class="form-group">
                    <label class="form-label">Upload Avatar</label>
                    <input type="file" name="avatar" accept="image/*" class="form-input">
                    @error('avatar') <span class="error-message">{{ $message }}</span> @enderror
                </div>
                <div class="btn-group" style="justify-content:center; margin-top:0.5rem;">
                    <button type="submit" class="btn btn-primary">Unggah Avatar</button>
                </div>
            </form>
        </div>

        <!-- Form -->
        <div class="profile-form-card">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="section-title">👤 Informasi Pribadi</div>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                    @error('name') <span class="error-message">{{ $message }}</span> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" class="form-input" value="{{ old('username', $user->username) }}" required>
                        @error('username') <span class="error-message">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                        @error('email') <span class="error-message">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="divider"></div>

                <div class="password-section">
                    <div class="section-title">🔐 Keamanan Password</div>
                    <div class="password-note">Kosongkan jika tidak ingin mengubah password</div>

                    <div class="form-group">
                        <label class="form-label">Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-input">
                        @error('current_password') <span class="error-message">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="new_password" class="form-input">
                            @error('new_password') <span class="error-message">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="new_password_confirmation" class="form-input">
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
