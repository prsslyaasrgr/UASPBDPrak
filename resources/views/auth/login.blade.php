<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sistem Pengelolaan Barang</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f6e1e8;
            color: #2e1620;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 390px;
            background-color: #ffffff;
            border: 1px solid #e6c3cf;
            border-radius: 14px;
            padding: 30px 28px;
            box-shadow: 0 10px 28px rgba(185, 58, 104, 0.1);
        }

        .login-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2e1620;
            margin-bottom: 4px;
        }

        .login-sub {
            font-size: 0.86rem;
            color: #7d5868;
            margin-bottom: 22px;
        }

        .alert-error {
            background-color: #fdecef;
            border: 1px solid #f6bec9;
            color: #a61d37;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 16px;
        }

        .field {
            margin-bottom: 15px;
        }

        .field label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: #2e1620;
        }

        .field input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dbaec0;
            border-radius: 8px;
            background-color: #fdf9fb;
            color: #2e1620;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field input:focus {
            border-color: #d64579;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(214, 69, 121, 0.15);
        }

        button {
            width: 100%;
            margin-top: 6px;
            padding: 10px 16px;
            background-color: #d64579;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        button:hover {
            background-color: #be3466;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="login-title">Sistem Pengelolaan Barang</div>
        <div class="login-sub">Silakan masuk menggunakan akun Anda</div>

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>
