<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Alkohol</title>
    <style>
        body{ font-family:Arial; background:#111; color:#fff; margin:0 }
        nav{ background:#000; padding:15px; }
        nav h2{ margin:0; color:#f39c12 }
        .container{ padding:20px }
        table{ width:100%; border-collapse:collapse; background:#222 }
        th,td{ padding:10px; border:1px solid #444; text-align:center }
        th{ background:#f39c12; color:black }
        a,button{ padding:6px 10px; border:none; text-decoration:none; border-radius:5px }
        .btn{ background:#f39c12; color:black }
        .btn-danger{ background:#e74c3c; color:white }
        .btn-edit{ background:#3498db; color:white }
        input{ width:100%; padding:8px; margin:5px 0 }
    </style>
</head>
<body>

<nav>
    <h2>🍺 Manajemen Alkohol</h2>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
