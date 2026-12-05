<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - GIFTSMART</title>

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

        .register-container {
            width: 100%;
            max-width: 440px;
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
            margin-bottom: 25px;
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

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .login-link a {
            color: #5271ff;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h1>GIFTSMART</h1>
    <p class="subtitle">Tạo tài khoản khách hàng</p>

    @if ($errors->any())
        <div class="error" style="margin-bottom: 15px;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="ho_ten">Họ và tên</label>
            <input
                type="text"
                id="ho_ten"
                name="ho_ten"
                value="{{ old('ho_ten') }}"
                placeholder="Nhập họ và tên"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Gmail</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="example@gmail.com"
                required
            >
        </div>

        <div class="form-group">
            <label for="mat_khau">Mật khẩu</label>
            <input
                type="password"
                id="mat_khau"
                name="mat_khau"
                placeholder="Ít nhất 8 ký tự"
                minlength="8"
                required
            >
        </div>

        <div class="form-group">
            <label for="mat_khau_confirmation">Xác nhận mật khẩu</label>
            <input
                type="password"
                id="mat_khau_confirmation"
                name="mat_khau_confirmation"
                placeholder="Nhập lại mật khẩu"
                required
            >
        </div>

        <button type="submit">Đăng ký</button>
    </form>

    <p class="login-link">
        Đã có tài khoản?
        <a href="{{ route('login') }}">Đăng nhập</a>
    </p>
</div>

</body>
</html>
