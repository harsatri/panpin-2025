@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<style>
    .page-header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        animation: slideInDown 0.6s ease-out;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 800;
        background: linear-gradient(135deg, #000000 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .btn {
        padding: 0.75rem 1.25rem;
        border-radius: 0.5rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #5DA7DB 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 138, 139, 0.3);
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #5DA7DB ;
        border: 1px solid #e5e7eb;
        padding: 0.5rem;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
    }

    .btn-danger {
        background: #dc2626;
        color: white;
        padding: 0.5rem;
    }

    .btn-danger:hover {
        background: #b91c1c;
    }

    .table-container {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: linear-gradient(135deg, #000000 100%);
    }

    thead th {
        color: #ffffff;
        padding: 1rem;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        text-align: left;
        white-space: nowrap;
    }

    tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.3s ease;
    }

    tbody tr:hover {
        background: linear-gradient(135deg, #E6E6E6 100%);
        transform: scale(1.002);
    }

    tbody td {
        padding: 1rem;
        font-size: 0.875rem;
        color: #1f2937;
    }

    .badge {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-green {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }

    .badge-red {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }

    .badge-blue {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
    }

    .badge-purple {
        background: linear-gradient(135deg, #e9d5ff 0%, #d8b4fe 100%);
        color: #6b21a8;
    }

    .user-avatar {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        background: linear-gradient(135deg, #5DA7DB 0%, #E6E6E6 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .last-login {
        font-size: 0.75rem;
        color: #6b7280;
    }

    .alert {
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
        animation: slideInDown 0.3s ease-out;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="page-header-section">
    <h1 class="page-title">Manajemen Pengguna</h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <span>➕</span>
        <span>Tambah</span>
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <strong>✅ Berhasil!</strong> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        <strong>❌ Error!</strong> {{ session('error') }}
    </div>
@endif

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Username</th>
                <th>Email</th>
                <th>Peran</th>
                <th>Status</th>
                <th>Last Login</th>
                <th>Total Transaksi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>
                        <div class="user-info">
                            <div class="user-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight: 600;">{{ $user->name }}</div>
                                @if($user->id === auth()->id())
                                    <div class="badge badge-purple" style="font-size: 0.65rem; padding: 0.25rem 0.5rem;">
                                        Anda
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @php
                            $badgeClass = 'badge-blue';
                            if ($user->peran === 'pemilik') {
                                $badgeClass = 'badge-purple';
                            } elseif ($user->peran === 'teknisi') {
                                $badgeClass = 'badge-green';
                            }
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                            {{ ucfirst($user->peran) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $user->status_akun === 'aktif' ? 'badge-green' : 'badge-red' }}">
                            {{ ucfirst($user->status_akun) }}
                        </span>
                    </td>
                    <td>
                        @if($user->last_login)
                            <div>{{ $user->last_login->format('d/m/Y') }}</div>
                            <div class="last-login">{{ $user->last_login->format('H:i') }} WIB</div>
                            <div class="last-login">{{ $user->last_login->diffForHumans() }}</div>
                        @else
                            <span style="color: #9ca3af; font-style: italic;">Belum pernah login</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <strong style="color: #4F8A8B;">
                            {{ $user->transactions()->count() ?? 0 }}
                        </strong>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-secondary" title="Edit">
                                ✏️
                            </a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" 
                                    onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Hapus">
                                        🗑️
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 3rem; color: #6b7280;">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">👤</div>
                        <div style="font-size: 1.125rem; font-weight: 600;">Belum ada user</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection