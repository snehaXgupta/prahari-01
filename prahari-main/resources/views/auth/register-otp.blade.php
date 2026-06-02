<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - Prahari</title>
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
            --success: #16a34a;
            --success-bg: #f0fdf4;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            background-color: var(--bg-color);
            color: var(--text-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px 0;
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
            margin-bottom: 24px;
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
        .subtitle {
            text-align: center;
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 28px;
            line-height: 1.5;
        }
        .subtitle strong { color: var(--text-dark); }
        .form-group { margin-bottom: 20px; }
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
            font-size: 22px;
            letter-spacing: 8px;
            text-align: center;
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
        .status-alert {
            background-color: var(--success-bg);
            border-left: 4px solid var(--success);
            color: var(--success);
            padding: 12px 16px;
            margin-bottom: 24px;
            border-radius: 4px;
            font-size: 14px;
        }
        .dev-otp {
            background-color: #fffbeb;
            border-left: 4px solid #f59e0b;
            color: #92400e;
            padding: 12px 16px;
            margin-bottom: 24px;
            border-radius: 4px;
            font-size: 14px;
        }
        .extras {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 24px;
            font-size: 14px;
            color: var(--text-light);
        }
        .extras a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            margin-left: 6px;
            transition: color 0.2s;
        }
        .extras a:hover { color: var(--text-dark); }
        .resend-form { display: inline; }
        .resend-form button {
            background: none;
            border: none;
            color: var(--primary);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            padding: 0;
            margin-left: 6px;
        }
        .resend-form button:hover { color: var(--text-dark); }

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
                <i class="bi bi-shield-lock"></i>
                <h2>Prahari</h2>
            </a>
        </div>

        <p class="subtitle">
            Enter the 6-digit code sent to<br>
            <strong>{{ $mobile }}</strong>
        </p>

        @if (session('status'))
            <div class="status-alert">{{ session('status') }}</div>
        @endif

        @if (session('dev_otp'))
            <div class="dev-otp">
                <strong>Dev mode:</strong> your OTP is <strong>{{ session('dev_otp') }}</strong>
                <br><small>(shown only because APP_DEBUG is enabled)</small>
            </div>
        @endif

        @if ($errors->any())
            <div class="error-alert">
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.otp.verify') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="otp">One-Time Password</label>
                <input type="text" id="otp" name="otp" class="form-control" inputmode="numeric"
                       autocomplete="one-time-code" maxlength="6" placeholder="••••••" required autofocus>
            </div>

            <button type="submit" class="btn-primary">Verify &amp; Continue</button>
        </form>

        <div class="extras">
            Didn't get the code?
            <form action="{{ route('register.otp.resend') }}" method="POST" class="resend-form">
                @csrf
                <button type="submit">Resend OTP</button>
            </form>
        </div>
        <div class="extras">
            <a href="{{ route('register') }}">Start over</a>
        </div>
    </div>
</body>
</html>
