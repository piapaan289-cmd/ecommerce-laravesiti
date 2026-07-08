<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #1c1c1c;
            --paper: #fafaf8;
            --line: #e7e5e0;
            --muted: #8a8a8a;
            --accent: #3d5a80;
        }

        body {
            background: var(--paper);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        .card {
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: none;
            padding: 36px 32px;
            width: 100%;
            max-width: 400px;
        }

        .card-header {
            background: transparent;
            border-bottom: none;
            text-align: left;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--ink);
            padding: 0 0 4px;
            letter-spacing: -0.01em;
        }

        .card-header .subtitle {
            display: block;
            font-size: 0.85rem;
            font-weight: 400;
            color: var(--muted);
            margin-top: 4px;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--ink);
        }

        .form-control {
            border-radius: 5px;
            padding: 10px 14px;
            border: 1px solid var(--line);
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--ink);
            box-shadow: none;
        }

        .btn-login {
            background: var(--ink);
            border: none;
            color: #fff;
            padding: 11px;
            font-weight: 600;
            font-size: 0.9rem;
            width: 100%;
            border-radius: 5px;
            transition: opacity 0.2s ease;
        }

        .btn-login:hover {
            opacity: 0.85;
            color: #fff;
        }

        .alert {
            border-radius: 6px;
            font-size: 0.85rem;
            padding: 12px 14px;
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
            font-size: 0.88rem;
            color: var(--muted);
        }

        .register-link a {
            color: var(--ink);
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            Login
            <span class="subtitle">Masuk ke akun Anda</span>
        </div>
        <div class="card-body px-0 pt-3">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control"
                           placeholder="Masukkan email" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="register-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>