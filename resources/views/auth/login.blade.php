<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Bioskop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            width: 360px;
            text-align: center;
        }
        .login-container h2 {
            margin-bottom: 20px;
            color: #007BFF;
        }
        .login-container form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            text-align: left;
            font-size: 14px;
        }
        .login-container form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        .login-container form button {
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .login-container form button:hover {
            background-color: #0056b3;
        }
        .error-message {
            color: #dc3545;
            margin-top: 12px;
            font-weight: bold;
            font-size: 14px;
        }
        .success-message {
            color: #198754;
            margin-bottom: 12px;
            font-weight: bold;
            font-size: 14px;
        }
        .login-icon {
            font-size: 50px;
            color: #007BFF;
            margin-bottom: 10px;
        }
        .register-link {
            margin-top: 16px;
            font-size: 14px;
        }
        .register-link a {
            color: #007BFF;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <i class="fas fa-film login-icon"></i>
        <h2>Login My Cinema App</h2>

        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="error-message">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>

            <button type="submit">Login</button>

            <p class="register-link">
                Belum punya akun? <a href="{{ route('register.form') }}">Daftar di sini</a>
            </p>
        </form>

        @if($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif
    </div>
</body>
</html>
