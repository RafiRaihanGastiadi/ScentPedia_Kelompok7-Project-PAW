<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ScentPedia - Katalog Wewangian Digital')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .text-soft { color: #a1a1aa; }

.btn-wishlist {
    color: #ffc107;
    border: 1px solid #ffc107;
    background: transparent;
}
.btn-wishlist:hover,
.btn-wishlist.active {
    background: #ffc107;
    color: #111;
}
        body { background-color: #0f0f11; color: #e4e4e7; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { background-color: #18181b; border: 1px solid #27272a; color: #f4f4f5; }
    </style>
</head>
<body>

    @include('layouts.navbar')

    <main class="py-4">
    @if (session('success'))
        <div class="container">
            <div class="alert alert-success py-2 mb-3">{{ session('success') }}</div>
        </div>
    @endif
    @yield('content')
</main>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>