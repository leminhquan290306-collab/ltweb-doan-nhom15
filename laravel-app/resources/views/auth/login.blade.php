
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - GIFTSMART</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #5271ff;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #5271ff;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #3d5ce0;
        }

        .error {
            color: #d93025;
            font-size: 14px;
            margin-top: 7px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h1>GIFTSMART</h1>
    <p class="subtitle">Đăng nhập tài khoản của bạn</p>

    @if ($errors->any())
        <div class="error" style="margin-bottom: 15px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Nhập email"
                required
            >
        </div>

        <div class="form-group">
            <label for="mat_khau">Mật khẩu</label>
            <input
                type="password"
                id="mat_khau"
                name="mat_khau"
                placeholder="Nhập mật khẩu"
                required
            >
        </div>

                <button type="submit">Đăng nhập</button>
    </form>

    <p style="text-align: center; margin-top: 22px; color: #666;">
        Chưa có tài khoản?
        <a href="{{ route('register') }}"
           style="color: #5271ff; font-weight: bold; text-decoration: none;">
            Đăng ký ngay
        </a>
    </p>
</div>

</body>
</html>
