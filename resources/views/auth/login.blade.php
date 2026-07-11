<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Go Qur'an Management System</title>
    <!-- Modern Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1F2970;
            --primary-gradient: linear-gradient(135deg, #1F2970 0%, #3746a6 100%);
            --bg-gradient: linear-gradient(135deg, #1F2970 0%, #0d1233 100%);
            --card-bg: #ffffff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --input-bg: #f9fafb;
            --input-border: #d1d5db;
            --input-focus: #1F2970;
            --success-color: #10b981;
            --error-color: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            transition: all 0.25s ease;
        }

        body {
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-main);
            overflow-x: hidden;
            position: relative;
        }

        /* Ambient Glow Blobs */
        .blob {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            filter: blur(130px);
            opacity: 0.15;
            z-index: 0;
            pointer-events: none;
        }
        .blob-1 {
            background-color: #ffffff;
            top: -10%;
            left: 10%;
        }
        .blob-2 {
            background-color: var(--primary-color);
            bottom: -10%;
            right: 10%;
        }

        .login-wrapper {
            z-index: 10;
            width: 100%;
            max-width: 480px;
            background: var(--card-bg);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
            margin: 20px;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form Area */
        .login-form-area {
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #ffffff;
        }

        .brand-logo-img {
            height: 110px;
            object-fit: contain;
            margin: 0 auto 24px auto;
            display: block;
            animation: float 4s ease-in-out infinite, fadeIn 1s ease-out;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0px); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .welcome-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 6px;
            text-align: center;
        }

        .welcome-subtitle {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 32px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .input-control {
            width: 100%;
            padding: 14px 16px;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 12px;
            color: var(--text-main);
            font-size: 15px;
            outline: none;
        }

        .input-control:focus {
            border-color: var(--input-focus);
            box-shadow: 0 0 0 3px rgba(31, 41, 112, 0.12);
            background: #ffffff;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 13px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--text-muted);
        }

        .remember-me input {
            cursor: pointer;
            accent-color: var(--primary-color);
        }

        .forgot-password {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 15px -3px rgba(31, 41, 112, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 15px 20px -3px rgba(31, 41, 112, 0.4);
            opacity: 0.95;
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .error-container {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid var(--error-color);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 24px;
            color: var(--error-color);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Responsive Layout */
        @media (max-height: 720px) {
            .login-wrapper {
                margin: 10px;
            }
            .login-form-area {
                padding: 24px 30px;
            }
            .brand-logo-img {
                height: 80px;
                margin-bottom: 16px;
            }
            .welcome-title {
                font-size: 20px;
                margin-bottom: 4px;
            }
            .welcome-subtitle {
                font-size: 13px;
                margin-bottom: 20px;
            }
            .form-group {
                margin-bottom: 14px;
            }
            .form-options {
                margin-bottom: 16px;
            }
        }

        @media (max-height: 600px) {
            body {
                align-items: flex-start;
                overflow-y: auto;
                padding: 20px 0;
            }
            .login-wrapper {
                margin: 0 auto;
            }
        }

        @media (max-width: 480px) {
            .login-wrapper {
                max-width: calc(100% - 32px);
                margin: 16px;
                border-radius: 20px;
            }
            .login-form-area {
                padding: 32px 24px;
            }
            .brand-logo-img {
                height: 80px;
                margin-bottom: 16px;
            }
            .welcome-title {
                font-size: 20px;
                margin-bottom: 4px;
            }
            .welcome-subtitle {
                font-size: 13px;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="login-wrapper">
        <!-- Form Area -->
        <div class="login-form-area">
            <!-- Brand Logo Image -->
            <img src="{{ asset('logo2.png') }}" alt="Go Qur'an Logo" class="brand-logo-img">
            
            <h1 class="welcome-title">Portal Keamanan</h1>
            <p class="welcome-subtitle">Go Qur'an Management System</p>

            @if ($errors->any())
                <div class="error-container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" id="loginForm">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" name="email" id="email" class="input-control" placeholder="nama@contoh.com" required value="{{ old('email') }}">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" name="password" id="password" class="input-control" placeholder="••••••••" required>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya</span>
                    </label>
                    <a href="#" class="forgot-password">Lupa kata sandi?</a>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Masuk</span>
                </button>
            </form>
        </div>
    </div>

</body>
</html>
