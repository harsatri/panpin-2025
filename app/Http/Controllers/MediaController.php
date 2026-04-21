<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * Download media with basic authorization checks.
     */
    public function download(Media $media)
    {
        if (! Auth::check()) {
            abort(401, 'Unauthorized');
        }

        if ($media->visibility === 'public' && $media->disk === 'public') {
            return redirect(asset('storage/'.$media->path));
        }

        $user = Auth::user();
        $canAccess = $user->isPemilik() || (int) $media->uploaded_by === (int) $user->id;

        if (! $canAccess) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        if (! Storage::disk($media->disk)->exists($media->path)) {
            abort(404, 'File tidak ditemukan di storage.');
        }

        return Storage::disk($media->disk)->download($media->path, $media->original_name);
    }
}
