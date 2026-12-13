<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $restaurant->name ?? 'Restaurant' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-stone-50 text-stone-800">

    <nav class="bg-white border-b">
        <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-bold text-lg">{{ $restaurant->name ?? 'Restaurant' }}</a>

            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('menu') }}">Menu</a>
                <a href="{{ route('reservations.create') }}" class="hover:text-amber-700 transition">Book a table</a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.categories.index') }}">Admin</a>
                    @endif
                    <a href="{{ route('dashboard') }}">My account</a>
                @else
                    <a href="{{ route('login') }}">Log in</a>
                    <a href="{{ route('register') }}" class="px-3 py-1 bg-stone-800 text-white rounded">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>{{ $slot }}</main>

    <footer class="border-t mt-16 py-8 text-center text-sm text-stone-500">
        {{ $restaurant->name ?? '' }} · {{ $restaurant->address ?? '' }}
    </footer>
</body>

</html>