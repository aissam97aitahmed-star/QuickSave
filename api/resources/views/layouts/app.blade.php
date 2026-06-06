<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Quick Link Saver' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.95),_transparent_30%),linear-gradient(145deg,_#f4efe6,_#d9e8f5)] text-slate-800">
    <div class="relative isolate min-h-screen overflow-hidden">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-[linear-gradient(135deg,_rgba(11,52,94,0.95),_rgba(15,123,108,0.92))]"></div>
        <div class="pointer-events-none absolute -left-16 top-24 h-64 w-64 rounded-full bg-white/25 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 right-0 h-72 w-72 rounded-full bg-teal-300/20 blur-3xl"></div>

        <div class="relative mx-auto flex min-h-screen w-full max-w-7xl flex-col px-4 py-8 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </div>
</body>
</html>
