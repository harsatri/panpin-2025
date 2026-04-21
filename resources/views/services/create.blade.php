@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
<style>
    .page-header {
        font-size: 1.75rem;
        font-weight: 700;
        color: #000000;
        margin-bottom: 1.5rem;
        border-radius: 1rem;
    }
    .card {
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 2rem;
        margin: auto;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .form-row {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #1A2A40;
    }
    .form-input, .form-select, .form-textarea {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 0.5rem;
        padding: 0.75rem;
        font-size: 0.95rem;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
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
        color: #FFFFFF;
    }
    .btn-secondary:hover {
        background: rgba(234, 125, 125, 1);
    }
</style>

<h1 class="page-header">Tambah Layanan Baru</h1>

<div class="card">
    <form action="{{ route('services.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Nama Layanan *</label>
            <input type="text" name="nama_layanan" class="form-input" value="{{ old('nama_layanan') }}" required>
            @error('nama_layanan')
                <span style="color: #dc2626; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Kategori *</label>
                <select name="kategori_layanan" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    <option value="sepatu" {{ old('kategori_layanan') === 'sepatu' ? 'selected' : '' }}>Sepatu</option>
                    <option value="sandal" {{ old('kategori_layanan') === 'sandal' ? 'selected' : '' }}>Sandal</option>
                    <option value="tas" {{ old('kategori_layanan') === 'tas' ? 'selected' : '' }}>Tas</option>
                </select>
            </div>

            <div class="form-group" style="flex:1;">
                <label class="form-label">Harga *</label>
                <input type="number" name="harga" class="form-input" value="{{ old('harga') }}" min="0" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-textarea" rows="3">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Estimasi Waktu *</label>
                <select name="estimasi_waktu" class="form-select" required>
                    <option value="">Pilih Estimasi</option>
                    <option value="standar" {{ old('estimasi_waktu') === 'standar' ? 'selected' : '' }}>Standar</option>
                    <option value="express" {{ old('estimasi_waktu') === 'express' ? 'selected' : '' }}>Express</option>
                </select>
            </div>

            <div class="form-group" style="flex:1;">
                <label class="form-label">Estimasi Hari *</label>
                <input type="number" name="estimasi_hari" class="form-input" value="{{ old('estimasi_hari', 3) }}" min="1" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Status Layanan *</label>
            <select name="status_layanan" class="form-select" required>
                <option value="aktif" {{ old('status_layanan', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ old('status_layanan') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Layanan</button>
        </div>
    </form>
</div>
@endsection
