<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Show user profile
     */
    public function profile()
    {
        $user = Auth::user();
        $profil = Profile::first();

        return view('profile.show', [
            'user' => $user,
            'profil' => $profil,
        ]);
    }

    /**
     * Show profile edit form
     */
    public function edit()
    {
        $user = Auth::user();
        $profil = Profile::first();

        return view('profile.edit', [
            'user' => $user,
            'profil' => $profil,
        ]);
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,'.$user->id,
            'email' => 'required|email|unique:users,email,'.$user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        // Update basic info
        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'];

        // Update password if provided
        if ($request->filled('new_password')) {
            if (! Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini salah']);
            }
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        return redirect()->route('profile')
            ->with('success', 'Profile berhasil diperbarui');
    }

    /**
     * Upload or replace the business profile logo.
     */
    public function uploadLogo(Request $request)
    {
        if (! Auth::user() || ! Auth::user()->isPemilik()) {
            abort(403, 'Hanya pemilik yang dapat mengunggah logo profil.');
        }

        $profil = Profile::first();
        if (! $profil) {
            abort(404, 'Profile tidak ditemukan.');
        }

        $collection = 'brand_logo';
        $allowedMimeTypes = Media::COLLECTIONS[$collection];
        $maxKb = (int) ceil(Media::MAX_SIZES[$collection] / 1024);

        $validated = $request->validate([
            'logo' => [
                'required',
                'file',
                'mimetypes:'.implode(',', $allowedMimeTypes),
                'max:'.$maxKb,
            ],
        ]);

        $file = $validated['logo'];
        $extension = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $filename = (string) Str::uuid().'.'.$extension;

        // Compute checksum before storing
        $checksum = hash('sha256', file_get_contents($file->getRealPath()));

        $path = $file->storeAs("profiles/{$profil->id}/logo", $filename, 'public');

        $profil->media()->create([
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

        return redirect()->route('profile')
            ->with('success', 'Logo profil berhasil diunggah.');
    }

    /**
     * Delete a profile logo from storage.
     */
    public function destroyLogo(Media $media)
    {
        if (! Auth::user() || ! Auth::user()->isPemilik()) {
            abort(403, 'Hanya pemilik yang dapat menghapus logo profil.');
        }

        $profil = Profile::first();
        if (! $profil || $media->mediable_type !== Profile::class || $media->mediable_id !== $profil->id) {
            abort(404);
        }

        if ($media->collection !== 'brand_logo') {
            abort(404);
        }

        if (Storage::disk($media->disk)->exists($media->path)) {
            Storage::disk($media->disk)->delete($media->path);
        }

        $media->delete();

        return redirect()->route('profile')
            ->with('success', 'Logo profil berhasil dihapus.');
    }

    /**
     * Update user's avatar (profile picture)
     */
    public function updateAvatar(Request $request)
    {
        $validated = $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $user = Auth::user();

        // Delete old avatar if exists
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');

        $user->avatar = $path;
        $user->save();

        return redirect()->route('profile')
            ->with('success', 'Avatar berhasil diperbarui');
    }
}
