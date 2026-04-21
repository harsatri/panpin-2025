<!DOCTYPE html>
<html>
<head>
    <title>403 - Akses Ditolak</title>
    <meta name="viewport" content="width=device-width">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: system-ui; background: #f8f9fa; color: #333; line-height: 1.6; }
        .container { max-width: 600px; margin: 4rem auto; padding: 2rem; background: white; border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .status { font-size: 4rem; color: #dc3545; text-align: center; margin-bottom: 1rem; }
        .message { font-size: 1.5rem; text-align: center; margin-bottom: 2rem; color: #6c757d; }
        .role-info { background: #e9ecef; padding: 1rem; border-radius: 0.5rem; margin: 1.5rem 0; }
        .btn { display: inline-block; padding: 0.75rem 1.5rem; margin: 0.5rem; border-radius: 0.5rem; text-decoration: none; font-weight: 500; transition: all 0.3s; }
        .btn-primary { background: #007bff; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
    </style>
</head>
<body>
    <div class="container">
        <div class="status">403</div>
        <h1 class="message">Akses Ditolak</h1>
        
        @if (isset($exception) && str_contains($exception->getMessage(), 'Role'))
            <div class="role-info">
                <strong>Role Anda:</strong> {{ Auth::user()->getRoleDisplayName() ?? 'Unknown' }}<br>
                <strong>Menuju halaman:</strong> {{ request()->path() }}<br>
            </div>
        @endif
        
        <div style="text-align: center; margin: 2rem 0;">
            <a href="{{ route('dashboard') }}" class="btn btn-primary">🏠 Dashboard</a>
            
            @if(Auth::user())
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary" onclick="return confirm('Logout?')">🚪 Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-success">🔐 Login Ulang</a>
            @endif
        </div>
        
        <p style="text-align: center; color: #6c757d; font-size: 0.9rem;">
            Jika masalah berlanjut, hubungi administrator.
        </p>
    </div>
</body>
</html>

