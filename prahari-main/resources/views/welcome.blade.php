<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prahari</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-color: #f8fafc;
            --text-dark: #1e293b;
            --text-light: #64748b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { 
            background-color: var(--bg-color); 
            color: var(--text-dark); 
            display: flex; 
            flex-direction: column; 
            min-height: 100vh; 
            align-items: center; 
            justify-content: center; 
        }
        .container { 
            text-align: center; 
            padding: 40px; 
            animation: fadeIn 0.8s ease-out;
        }
        .logo-icon i { 
            font-size: 80px; 
            color: var(--primary); 
            margin-bottom: 24px; 
            display: block;
        }
        h1.brand-name { 
            font-size: 56px; 
            font-weight: 800; 
            color: var(--primary); 
            letter-spacing: 3px; 
            margin-bottom: 8px; 
            text-transform: uppercase; 
        }
        p.tagline { 
            font-size: 22px; 
            font-weight: 500; 
            color: var(--text-light); 
            margin-bottom: 48px; 
            letter-spacing: 0.5px;
        }
        .btn-group { 
            display: flex; 
            gap: 20px; 
            justify-content: center; 
        }
        .btn { 
            padding: 14px 32px; 
            border-radius: 8px; 
            text-decoration: none; 
            font-weight: 600; 
            font-size: 16px; 
            transition: all 0.3s ease; 
            border: 2px solid var(--primary); 
        }
        .btn-primary { 
            background-color: var(--primary); 
            color: white; 
        }
        .btn-primary:hover { 
            background-color: var(--primary-hover); 
            border-color: var(--primary-hover); 
            transform: translateY(-2px);
        }
        .btn-outline { 
            background-color: transparent; 
            color: var(--primary); 
        }
        .btn-outline:hover { 
            background-color: var(--primary); 
            color: white; 
            transform: translateY(-2px);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo-icon">
            <i class="bi bi-shield-check"></i>
        </div>
        <h1 class="brand-name">Prahari</h1>
        <p class="tagline">Safer Society, Safer Tomorrow</p>
        
        <div class="btn-group">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: text-bottom; margin-right: 6px;">
                                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                            </svg>
                            Register as New Prahari
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
</body>
</html>
