<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - AI Health Assistant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f8fb; color: #12344d; }
        .brand { color: #0b6e8a; font-weight: 700; }
        .panel { background: #fff; border: 1px solid #d5e5ec; border-radius: 12px; }
        .btn-primary { --bs-btn-bg: #0b6e8a; --bs-btn-border-color: #0b6e8a;
            --bs-btn-hover-bg: #095a71; --bs-btn-hover-border-color: #095a71;
            --bs-btn-active-bg: #074759; --bs-btn-active-border-color: #074759; }
    </style>
</head>
<body>
    <main class="container py-5">
        <div class="panel mx-auto p-4" style="max-width: @yield('width', '420px')">
            <p class="brand mb-3">AI Health Assistant</p>
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </div>
    </main>
</body>
</html>
