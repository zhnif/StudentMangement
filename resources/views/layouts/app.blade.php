
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manajemen Siswa')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        nav {
            background: #172554;
            color: white;
            padding: 18px 6%;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #0000000d;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .primary { background: #2563eb; color: white; }
        .success { background: #16a34a; color: white; }
        .danger { background: #dc2626; color: white; }
        .secondary { background: #64748b; color: white; }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin: 7px 0 15px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
        }

        label { font-weight: bold; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th { background: #eff6ff; }

        .alert {
            padding: 13px;
            background: #dcfce7;
            color: #166534;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .error { color: #dc2626; font-size: 13px; }

        .table-wrap { overflow-x: auto; }

        @media(max-width: 600px) {
            .card { padding: 15px; }
            th, td { padding: 9px; }
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('siswa.index') }}">
        STUDENT MANAGEMENT
    </a>
</nav>

<div class="container">

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>
