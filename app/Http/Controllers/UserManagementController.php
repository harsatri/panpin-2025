<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserManagementController extends Controller
{
    /**
     * Apply middleware to all methods
     */
    public function __construct()
    {
        // Authorize all user management actions to pemilik only
        $this->middleware(function ($request, $next) {
            if (Gate::denies('manage-users')) {
                abort(403, 'Hanya pemilik yang dapat mengakses halaman ini.');
            }

            return $next($request);
        });
    }

    /**
     * Display a listing of users
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        $profil = Profile::first();

        return view('users.index', compact('users', 'profil'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $profil = Profile::first();

        return view('users.create', compact('profil'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'peran' => 'required|in:pemilik,kasir,teknisi',
            'status_akun' => 'required|in:aktif,nonaktif',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'peran' => $validated['peran'],
            'status_akun' => $validated['status_akun'],
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Show the form for editing the user
     */
    public function edit(User $user)
    {
        $profil = Profile::first();

        return view('users.edit', compact('user', 'profil'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,'.$user->id,
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'peran' => 'required|in:pemilik,kasir,teknisi',
            'status_akun' => 'required|in:aktif,nonaktif',
        ]);

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        $user->peran = $validated['peran'];
        $user->status_akun = $validated['status_akun'];

        // Update password only if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    /**
     * Remove the specified user from storage.
     *
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Exception
     */
    public function destroy(User $user)
    {
        try {
            DB::beginTransaction();

            // Delete related transactions
            $user->transactions()->delete();

            // Delete user
            $user->delete();

            DB::commit();

            return redirect()->route('users.index')
                ->with('success', "User {$user->name} berhasil dihapus");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', "Gagal menghapus user: {$e->getMessage()}");
        }
    }
}
