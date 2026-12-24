<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BengkelKu</title>
    <style>
        :root {
            --bg: #f4f5fb;
            --card: #ffffff;
            --text: #32475c;
            --muted: #6e7d8c;
            --primary: #696cff;
            --primary-hover: #5f61e6;
            --border: #d9dee3;
            --danger-bg: #fff2f0;
            --danger-border: #ffccc7;
            --danger-text: #cf1322;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: radial-gradient(circle at top right, #e7e7ff 0%, var(--bg) 55%);
            color: var(--text);
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: var(--card);
            border: 1px solid rgba(50, 71, 92, 0.08);
            border-radius: 14px;
            box-shadow: 0 12px 32px rgba(50, 71, 92, 0.08);
            padding: 32px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .brand-badge {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--primary);
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 18px;
        }

        .brand h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .brand p {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--muted);
        }

        .alert {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .field {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            color: var(--text);
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(105, 108, 255, 0.15);
        }

        .toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            padding: 4px 6px;
        }

        .row-between {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--muted);
            font-weight: 500;
            margin: 0;
        }

        .btn-primary {
            width: 100%;
            padding: 12px 16px;
            border: none;
            border-radius: 8px;
            background: var(--primary);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .demo-box {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px dashed var(--border);
        }

        .demo-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .demo-actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .demo-btn {
            padding: 8px 6px;
            border: 1px solid var(--border);
            background: #f8f9fc;
            color: var(--text);
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .demo-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
    </style>
</head>
<body>
    <main class="auth-card">
        <div class="brand">
            <div class="brand-badge">BK</div>
            <div>
                <h1>BengkelKu</h1>
                <p>Masuk ke panel operasional &amp; work order</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@bengkelku.test"
                    required
                    autofocus
                >
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                    >
                    <button type="button" class="toggle-btn" id="togglePassword">Lihat</button>
                </div>
            </div>

            <div class="row-between">
                <label class="check">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn-primary">Masuk</button>
        </form>

        <div class="demo-box">
            <div class="demo-title">Isi cepat akun uji (RoleUserSeeder)</div>
            <div class="demo-actions">
                <button type="button" class="demo-btn" data-email="admin@bengkelku.test">Admin</button>
                <button type="button" class="demo-btn" data-email="mekanik@bengkelku.test">Mekanik</button>
                <button type="button" class="demo-btn" data-email="customer@bengkelku.test">Customer</button>
            </div>
        </div>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.getElementById('togglePassword');

        toggleBtn.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleBtn.textContent = isHidden ? 'Sembunyi' : 'Lihat';
        });

        document.querySelectorAll('.demo-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('email').value = btn.dataset.email;
                passwordInput.value = 'password123';
            });
        });
    </script>
</body>
</html>