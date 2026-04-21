@extends('layouts.app')

@section('title', 'Edit Layanan')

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
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }
    .gallery-item {
        border: 1px solid #ddd;
        border-radius: 0.5rem;
        padding: 0.75rem;
        background: #fafafa;
    }
    .gallery-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 0.375rem;
        margin-bottom: 0.5rem;
    }
    .upload-box {
        margin-top: 2rem;
        border-top: 1px solid #eee;
        padding-top: 1.5rem;
    }
</style>

<h1 class="page-header">Edit Layanan</h1>

<div class="card">
    <form action="{{ route('services.update', $service->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Nama Layanan *</label>
            <input 
                type="text" 
                name="nama_layanan" 
                class="form-input" 
                value="{{ old('nama_layanan', $service->nama_layanan) }}"
                required
            >
        </div>

        <div class="form-row">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Kategori *</label>
                <select name="kategori_layanan" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    <option value="sepatu" {{ old('kategori_layanan', $service->kategori_layanan) === 'sepatu' ? 'selected' : '' }}>Sepatu</option>
                    <option value="sandal" {{ old('kategori_layanan', $service->kategori_layanan) === 'sandal' ? 'selected' : '' }}>Sandal</option>
                    <option value="tas" {{ old('kategori_layanan', $service->kategori_layanan) === 'tas' ? 'selected' : '' }}>Tas</option>
                </select>
            </div>

            <div class="form-group" style="flex:1;">
                <label class="form-label">Harga *</label>
                <input 
                    type="number" 
                    name="harga" 
                    class="form-input" 
                    value="{{ old('harga', $service->harga) }}"
                    min="0"
                    required
                >
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-textarea" rows="3">{{ old('deskripsi', $service->deskripsi) }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Estimasi Waktu *</label>
                <select name="estimasi_waktu" class="form-select" required>
                    <option value="">Pilih Estimasi</option>
                    <option value="standar" {{ old('estimasi_waktu', $service->estimasi_waktu) === 'standar' ? 'selected' : '' }}>Standar</option>
                    <option value="express" {{ old('estimasi_waktu', $service->estimasi_waktu) === 'express' ? 'selected' : '' }}>Express</option>
                </select>
            </div>

            <div class="form-group" style="flex:1;">
                <label class="form-label">Estimasi Hari *</label>
                <input 
                    type="number" 
                    name="estimasi_hari" 
                    class="form-input" 
                    value="{{ old('estimasi_hari', $service->estimasi_hari) }}"
                    min="1"
                    required
                >
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Status Layanan *</label>
            <select name="status_layanan" class="form-select" required>
                <option value="aktif" {{ old('status_layanan', $service->status_layanan) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ old('status_layanan', $service->status_layanan) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update Layanan</button>
        </div>
    </form>
</div>

<div class="card upload-box">
    <h2 class="page-header" style="font-size: 1.25rem; margin-bottom: 1rem;">Upload Gambar Layanan</h2>

    <form action="{{ route('services.images.store', $service->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label class="form-label">Pilih Gambar (JPG/PNG/WebP, max 5MB)</label>
            <input type="file" name="image" class="form-input" accept="image/jpeg,image/png,image/webp" required>
            @error('image') <span style="color:#dc2626;font-size:.875rem;">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Upload Gambar</button>
    </form>

    <div class="gallery-grid">
        @forelse($service->images()->latest()->get() as $image)
            <div class="gallery-item">
                @if($image->thumbnail_url)
                    <img src="{{ $image->thumbnail_url }}" alt="{{ $image->original_name }}">
                @endif

                <div style="font-size:.75rem; margin-bottom:.5rem; color:#555;">
                    {{ $image->original_name }}<br>
                    {{ $image->formatted_size }}
                </div>

                <form action="{{ route('services.images.destroy', [$service->id, $image->id]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary" style="width:100%;">Hapus</button>
                </form>
            </div>
        @empty
            <p style="color:#666;">Belum ada gambar untuk layanan ini.</p>
        @endforelse
    </div>
</div>
@endsection
