<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personal Finance Manager</title>
    <style>
        body{font-family:system-ui,Arial,sans-serif;margin:0;background:#f5f6f8;color:#1c2330}
        nav{background:#14213d;padding:14px 24px;color:#fff}
        nav a{color:#fff;margin-left:20px;text-decoration:none}
        main{max-width:1000px;margin:24px auto;padding:0 16px}
        .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}
        .card{background:#fff;border-radius:10px;padding:16px;margin-bottom:16px;box-shadow:0 1px 3px #0002;overflow-x:auto}
        .card b{display:block;font-size:24px;margin-top:6px}
        table{width:100%;border-collapse:collapse;font-size:14px}
        th,td{padding:8px;border-bottom:1px solid #e5e7eb;text-align:left}
        .num{text-align:right}
        .bar{background:#e5e7eb;border-radius:4px;height:8px;width:140px}
        .bar span{display:block;height:8px;border-radius:4px;background:#2a9d5c}
        .over{color:#c0392b}.bar .over{background:#c0392b}
        input,select,button{padding:7px;border:1px solid #cbd0d8;border-radius:6px}
        button{background:#14213d;color:#fff;cursor:pointer}
    </style>
</head>
<body>
<nav><strong>Personal Finance Manager</strong><a href="{{ route('dashboard') }}">Dashboard</a><a href="{{ route('transactions.index') }}">Transactions</a></nav>
<main>
    @if (session('status'))<div class="card">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="card over">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
</body>
</html>
