@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div style="max-width:900px;margin:2rem auto;padding:1rem">
    @if(session('success'))
        <div style="padding:0.75rem 1rem;background:#def7ec;border:1px solid #d1fae5;border-radius:6px;margin-bottom:1rem">{{ session('success') }}</div>
    @endif

    <div style="display:flex;gap:1.5rem;align-items:center">
        <div style="width:120px;height:120px;border-radius:50%;overflow:hidden;background:#f3f4f6;display:flex;align-items:center;justify-content:center">
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" style="width:100%;height:100%;object-fit:cover">
            @else
                <div style="font-size:3rem">👤</div>
            @endif
        </div>

        <div>
            <h1 style="margin:0 0 0.25rem">{{ $user->name }}</h1>
            <div style="color:#6b7280">{{ ucfirst($user->peran) }}</div>
            <div style="margin-top:0.5rem">
                <div><strong>Username:</strong> {{ $user->username }}</div>
                <div><strong>Email:</strong> {{ $user->email }}</div>
                <div><strong>Member sejak:</strong> {{ $user->created_at->format('d M Y') }}</div>
            </div>

            <div style="margin-top:1rem">
                <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profil</a>
            </div>
        </div>
    </div>
</div>
@endsection
