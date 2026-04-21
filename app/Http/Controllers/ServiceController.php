<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Profile;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     * Route protected by middleware('role:kasir,pemilik')
     */
    public function index(Request $request)
    {
        $query = Service::query();

        if ($request->has('search') && $request->search) {
            $query->where('nama_layanan', 'like', '%'.$request->search.'%');
        }

        if ($request->has('status')) {
            $query->where('status_layanan', $request->status);
        }

        $services = $query->orderBy('created_at', 'desc')->paginate(10);
        $profil = Profile::first();

        return view('services.index', compact('services', 'profil'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $profil = Profile::first();

        return view('services.create', compact('profil'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        $profil = Profile::first();

        return view('services.show', compact('service', 'profil'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'kategori_layanan' => 'required|in:sepatu,sandal,tas',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'estimasi_waktu' => 'required|in:standar,express',
            'estimasi_hari' => 'required|integer|min:1',
            'status_layanan' => 'required|in:aktif,nonaktif',
        ]);

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'service berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        $profil = Profile::first();

        return view('services.edit', compact('service', 'profil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'kategori_layanan' => 'required|in:sepatu,sandal,tas',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'estimasi_waktu' => 'required|in:standar,express',
            'estimasi_hari' => 'required|integer|min:1',
            'status_layanan' => 'required|in:aktif,nonaktif',
        ]);

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'service berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        // Check if service has transactions
        if ($service->transaksi()->count() > 0) {
            return redirect()->route('services.index')
                ->with('error', 'Tidak dapat menghapus service yang sudah memiliki transaksi');
        }

        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'service berhasil dihapus');
    }

    /**
     * Upload service gallery image (pemilik only).
     */
    public function uploadImage(Request $request, Service $service)
    {
        if (! Auth::user() || ! Auth::user()->isPemilik()) {
            abort(403, 'Hanya pemilik yang dapat upload gambar layanan.');
        }

        $collection = 'service_gallery';
        $allowedMimeTypes = Media::COLLECTIONS[$collection];
        $maxKb = (int) ceil(Media::MAX_SIZES[$collection] / 1024);

        $validated = $request->validate([
            'image' => [
                'required',
                'file',
                'mimetypes:'.implode(',', $allowedMimeTypes),
                'max:'.$maxKb,
            ],
        ]);

        $file = $validated['image'];
        $extension = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $filename = (string) Str::uuid().'.'.$extension;

        // Compute checksum before storing
        $checksum = hash('sha256', file_get_contents($file->getRealPath()));

        $path = $file->storeAs("services/{$service->id}/gallery", $filename, 'public');

        $service->media()->create([
            'collection' => $collection,
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize(),
            'disk' => 'public',
            'path' => $path,
            'visibility' => 'public',
            'checksum' => $checksum,
            'uploaded_by' => Auth::id(),
            'uploaded_at' => now(),
        ]);

        return redirect()->route('services.edit', $service->id)
            ->with('success', 'Gambar layanan berhasil diunggah.');
    }

    /**
     * Delete service gallery image (pemilik only).
     */
    public function destroyImage(Service $service, Media $media)
    {
        if (! Auth::user() || ! Auth::user()->isPemilik()) {
            abort(403, 'Hanya pemilik yang dapat menghapus gambar layanan.');
        }

        if (
            $media->mediable_type !== Service::class
            || (int) $media->mediable_id !== (int) $service->id
            || $media->collection !== 'service_gallery'
        ) {
            abort(404, 'Media tidak ditemukan untuk layanan ini.');
        }

        if (Storage::disk($media->disk)->exists($media->path)) {
            Storage::disk($media->disk)->delete($media->path);
        }

        $media->delete();

        return redirect()->route('services.edit', $service->id)
            ->with('success', 'Gambar layanan berhasil dihapus.');
    }
}
