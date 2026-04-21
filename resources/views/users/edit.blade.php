@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<style>
    .page-header {
        font-size: 1.75rem;
        font-weight: 700;
        color: #000000;
        margin-bottom: 1.5rem;
    }

    .card {
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 2rem;
        margin: 0 auto;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #1A2A40;
    }

    .form-input, .form-select {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 0.5rem;
        padding: 0.75rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-input:focus, .form-select:focus {
        border-color: #5DA7DB;
        outline: none;
        box-shadow: 0 0 0 3px rgba(79,138,139,0.1);
    }

    .btn {
        padding: 0.75rem 1.25rem;
        border-radius: 0.5rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: #5DA7DB;
        color: white;
    }

    .btn-primary:hover {
        background: #a3cdebff;
    }

    .btn-secondary {
        background: #dc2626;
        color: white;
    }

    .btn-secondary:hover {
        background: rgba(234, 125, 125, 1);
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
    }

    .help-text {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    .info-box {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
        font-size: 0.875rem;
        color: #075985;
    }

    /* Role Selection Cards */
    .role-selection {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-top: 0.5rem;
    }

    .role-option {
        position: relative;
    }

    .role-option input[type="radio"] {
        position: absolute;
        opacity: 0;
    }

    .role-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        padding: 1.25rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
        text-align: center;
    }

    .role-option input[type="radio"]:checked + .role-label {
        border-color: #5DA7DB;
        background: linear-gradient(135deg, rgba(93, 167, 219, 0.1) 0%, rgba(93, 167, 219, 0.05) 100%);
    }

    .role-label:hover {
        border-color: #5DA7DB;
        transform: translateY(-2px);
    }

    .role-icon {
        font-size: 2rem;
    }

    .role-name {
        font-weight: 600;
        color: #111827;
        font-size: 0.9rem;
    }

    .role-desc {
        font-size: 0.7rem;
        color: #6b7280;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .role-selection {
            grid-template-columns: 1fr;
        }
    }
</style>

<h1 class="page-header">Edit User: {{ $user->name }}</h1>

@if ($errors->any())
    <div class="alert-error">
        <strong>❌ Terjadi Kesalahan:</strong>
        <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Nama Lengkap *</label>
            <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Username *</label>
                <input type="text" name="username" class="form-input" value="{{ old('username', $user->username) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
            </div>
        </div>

        <div class="info-box">
            <strong>💡 Info:</strong> Kosongkan password jika tidak ingin mengubahnya.
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-input">
                <div class="help-text">Minimal 8 karakter</div>
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-input">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Peran / Role *</label>
            <div class="role-selection">
                {{-- Pemilik --}}
                <div class="role-option">
                    <input 
                        type="radio" 
                        id="role_pemilik" 
                        name="peran" 
                        value="pemilik" 
                        {{ old('peran', $user->peran) === 'pemilik' ? 'checked' : '' }}>
                    <label for="role_pemilik" class="role-label">
                        <span class="role-icon">👑</span>
                        <span class="role-name">Pemilik</span>
                        <span class="role-desc">Akses penuh</span>
                    </label>
                </div>

                {{-- Kasir --}}
                <div class="role-option">
                    <input 
                        type="radio" 
                        id="role_kasir" 
                        name="peran" 
                        value="kasir" 
                        {{ old('peran', $user->peran) === 'kasir' ? 'checked' : '' }}>
                    <label for="role_kasir" class="role-label">
                        <span class="role-icon">💼</span>
                        <span class="role-name">Kasir</span>
                        <span class="role-desc">Kelola transaksi</span>
                    </label>
                </div>

                {{-- Teknisi --}}
                <div class="role-option">
                    <input 
                        type="radio" 
                        id="role_teknisi" 
                        name="peran" 
                        value="teknisi" 
                        {{ old('peran', $user->peran) === 'teknisi' ? 'checked' : '' }}>
                    <label for="role_teknisi" class="role-label">
                        <span class="role-icon">🔧</span>
                        <span class="role-name">Teknisi</span>
                        <span class="role-desc">Update status</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Status Akun *</label>
            <select name="status_akun" class="form-select" required>
                <option value="aktif" {{ old('status_akun', $user->status_akun) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ old('status_akun', $user->status_akun) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>

@endsection