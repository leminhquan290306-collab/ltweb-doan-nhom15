
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản lý cửa hàng quà tặng')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #333;
        }

        .header {
            background: #8b5e3c;
            color: white;
            padding: 18px 30px;
            font-size: 21px;
            font-weight: bold;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }

        h2 {
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f7f1eb;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }
        /* Sửa kích thước nút phân trang */
        .content nav svg {
            width: 16px !important;
            height: 16px !important;
            display: inline-block;
        }

        .content nav {
            margin-top: 20px;
        }

        .content nav a,
        .content nav span {
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        CỬA HÀNG QUÀ TẶNG
    </div>

    <main class="container">
        @yield('content')
    </main>
</body>
</html>
