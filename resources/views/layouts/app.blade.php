
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Management')</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        :root {
            --dark: #111827;
            --teal: #14B8A6;
            --cloud: #F1F5F9;
            --glass: rgba(255,255,255,.72);
            --border: rgba(255,255,255,.65);
            --muted: #64748B;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at 10% 10%, #CCFBF1, transparent 35%),
                radial-gradient(circle at 90% 90%, #CBD5E1, transparent 35%),
                var(--cloud);
            color: var(--dark);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        button, input, select, textarea {
            font: inherit;
        }

        .navbar {
            background: rgba(17,24,39,.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 20px 6%;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .brand {
            color: white;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand span {
            color: var(--teal);
        }

        .nav-tag {
            color: #99F6E4;
            font-size: 12px;
        }

        .container {
            width: min(1200px, 92%);
            margin: 40px auto;
        }

        .glass {
            background: var(--glass);
            border: 1px solid var(--border);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(15,23,42,.06);
        }

        .card {
            padding: 28px;
            margin-bottom: 24px;
        }

        h1, h2, h3 {
            letter-spacing: -1px;
        }

        h2 {
            font-size: clamp(20px, 3vw, 27px);
            margin-bottom: 9px;
        }

        p {
            color: var(--muted);
            line-height: 1.7;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            padding: 11px 16px;
            border: 0;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-2px);
            filter: brightness(.95);
        }

        .primary {
            background: var(--teal);
            color: #042F2E;
        }

        .success {
            background: #D1FAE5;
            color: #065F46;
        }

        .danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        .secondary {
            background: #E2E8F0;
            color: #334155;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px;
            margin: 9px 0 18px;
            border: 1px solid #CBD5E1;
            border-radius: 11px;
            outline: none;
            background: rgba(255,255,255,.8);
            color: var(--dark);
            transition: .2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(20,184,166,.12);
        }

        label {
            font-size: 13px;
            font-weight: 700;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            color: #64748B;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .7px;
            background: rgba(20,184,166,.08);
        }

        th, td {
            padding: 17px 13px;
            text-align: left;
            border-bottom: 1px solid rgba(148,163,184,.2);
        }

        td {
            font-size: 13px;
        }

        tbody tr:hover {
            background: rgba(20,184,166,.06);
        }

        .alert {
            padding: 16px;
            margin-bottom: 20px;
            background: #D1FAE5;
            color: #065F46;
            border-radius: 12px;
        }

        .error {
            color: #DC2626;
            font-size: 12px;
            margin-top: -12px;
            margin-bottom: 12px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 22px;
        }

        .pagination a, .pagination span {
            padding: 9px 13px;
            border-radius: 9px;
            background: white;
            color: var(--dark);
            font-size: 13px;
        }

        .pagination .active span {
            background: var(--teal);
        }

        footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            padding: 30px 10px;
        }

/* MOBILE FLOATING NAVIGATION */

.mobile-nav {
    display: none;
}

@media (max-width: 768px) {

    body {
        padding-bottom: 110px;
    }

    .navbar {
        position: relative;
        top: auto;
    }

    .mobile-nav {
        display: flex;
        position: fixed;
        z-index: 9999;

        left: 50%;
        bottom: calc(16px + env(safe-area-inset-bottom));
        transform: translateX(-50%);

        width: min(370px, calc(100% - 32px));
        padding: 10px;

        align-items: center;
        justify-content: space-around;
        gap: 5px;

        background: rgba(17, 24, 39, .88);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);

        border: 1px solid rgba(255,255,255,.12);
        border-radius: 22px;

        box-shadow:
            0 12px 40px rgba(15,23,42,.25),
            inset 0 1px rgba(255,255,255,.08);
    }

    .mobile-nav a {
        flex: 1;
        min-width: 0;

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;

        padding: 10px 5px;
        border-radius: 15px;

        color: #94A3B8;
        font-size: 10px;
        font-weight: 600;

        transition: .2s ease;
    }

    .mobile-nav a svg {
        width: 21px;
        height: 21px;
        stroke-width: 1.8;
    }

    .mobile-nav a.active {
        background: rgba(20,184,166,.15);
        color: #2DD4BF;
    }

    .mobile-nav a:active {
        transform: scale(.94);
    }
}

        @media(max-width: 768px) {
            .navbar {
                padding: 17px 5%;
            }

            .container {
                width: 94%;
                margin: 22px auto;
            }

            .card {
                padding: 19px;
                border-radius: 16px;
                margin-bottom: 16px;
            }

            .btn {
                padding: 11px 13px;
            }

            .nav-tag {
                font-size: 10px;
            }
        }

        @media(max-width: 480px) {
            .container {
                width: 93%;
            }

            .card {
                padding: 16px;
            }

            .actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ route('siswa.index') }}" class="brand">
            STUDENT<span>.</span>APP
        </a>

        <div class="nav-tag">
            MANAGEMENT SYSTEM / 2026
        </div>
    </nav>

    <main class="container">

        @if(session('success'))
            <div class="alert">
                ✓ {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

<nav class="mobile-nav">

    <a href="{{ route('siswa.index') }}"
       class="{{ request()->routeIs('siswa.index') ? 'active' : '' }}">

        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-linecap="round"
             stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>

        <span>Beranda</span>
    </a>

    <a href="{{ route('siswa.create') }}"
       class="{{ request()->routeIs('siswa.create') ? 'active' : '' }}">

        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-linecap="round"
             stroke-linejoin="round">
            <circle cx="10" cy="8" r="4"/>
            <path d="M3 21v-2a7 7 0 0 1 14 0v2"/>
            <path d="M19 8v6M16 11h6"/>
        </svg>

        <span>Tambah</span>
    </a>

    <a href="{{ route('siswa.index') }}#database">

        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-linecap="round"
             stroke-linejoin="round">
            <ellipse cx="12" cy="5" rx="9" ry="3"/>
            <path d="M3 5v14c0 1.7 4 3 9 3s9-1.3 9-3V5"/>
            <path d="M3 12c0 1.7 4 3 9 3s9-1.3 9-3"/>
        </svg>

        <span>Database</span>
    </a>

</nav>

    <footer>
        STUDENT MANAGEMENT SYSTEM
        <br>
        Built with Laravel & SQLite
    </footer>

</body>
</html>

