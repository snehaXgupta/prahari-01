<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Prahari</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --border: #e2e8f0;
            --error: #ef4444;
            --error-bg: #fef2f2;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { 
            background-color: var(--bg-color); 
            color: var(--text-dark); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
        }
        .login-container { 
            background-color: var(--card-bg); 
            width: 100%; 
            max-width: 420px; 
            padding: 48px 40px; 
            border-radius: 16px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            border: 1px solid var(--border);
            animation: fadeIn 0.5s ease-out;
        }
        .logo { 
            text-align: center; 
            margin-bottom: 32px; 
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .logo a {
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .logo i { 
            font-size: 50px; 
            color: var(--primary); 
            margin-bottom: 12px; 
        }
        .logo h2 { 
            font-size: 26px; 
            font-weight: 800; 
            color: var(--primary); 
            letter-spacing: 1.5px; 
            text-transform: uppercase; 
        }
        .form-group { margin-bottom: 24px; }
        .form-group label { 
            display: block; 
            font-size: 14px; 
            font-weight: 600; 
            margin-bottom: 8px; 
            color: var(--text-dark); 
        }
        .form-control { 
            width: 100%; 
            padding: 12px 16px; 
            border: 1px solid var(--border); 
            border-radius: 8px; 
            font-size: 15px; 
            outline: none; 
            transition: all 0.3s ease; 
            background-color: #f8fafc;
        }
        .form-control:focus { 
            border-color: var(--primary); 
            background-color: var(--card-bg);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        .btn-primary { 
            width: 100%; 
            padding: 14px; 
            background-color: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 8px; 
            font-size: 16px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: background-color 0.3s, transform 0.1s; 
            margin-top: 8px; 
        }
        .btn-primary:hover { background-color: var(--primary-hover); }
        .btn-primary:active { transform: scale(0.98); }
        
        .error-alert {
            background-color: var(--error-bg);
            border-left: 4px solid var(--error);
            padding: 12px 16px;
            margin-bottom: 24px;
            border-radius: 4px;
        }
        .error-list { 
            color: var(--error); 
            font-size: 14px; 
            padding-left: 16px; 
            margin: 0;
        }
        .extras { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-top: 24px; 
            font-size: 14px; 
        }
        .extras label {
            display: flex; 
            align-items: center; 
            gap: 8px; 
            cursor: pointer;
            color: var(--text-light);
            font-weight: 500;
        }
        .extras input[type="checkbox"] {
            accent-color: var(--primary);
            width: 16px;
            height: 16px;
        }
        .extras a { 
            color: var(--primary); 
            text-decoration: none; 
            font-weight: 600; 
            transition: color 0.2s;
        }
        .extras a:hover { color: var(--text-dark); }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <a href="{{ url('/') }}">
                <i class="bi bi-shield-check"></i>
                <h2>Prahari</h2>
            </a>
        </div>

        @if ($errors->any())
            <div class="error-alert">
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('loginCode') }}" method="GET">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn-primary">Sign In</button>
        </form>

        <div class="extras">
            <label>
                <input type="checkbox" name="remember_me" value="1"> Remember me
            </label>
            @if (Route::has('register'))
                <a href="{{ route('register') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: text-bottom; margin-right: 4px;">
                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                    </svg>
                    Register as New Prahari
                </a>
            @endif
        </div>
    </div>
</body>
</html>
