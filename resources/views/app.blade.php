<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Service Booking App')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow mb-6">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('services.index') }}" class="font-bold text-lg text-blue-600">ServiceBooking</a>
            <div class="space-x-4">
                <a href="{{ route('services.index') }}" class="text-gray-700 hover:text-blue-600">Services</a>
                <a href="{{ route('bookings.index') }}" class="text-gray-700 hover:text-blue-600">Bookings</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        
        @yield('content')
    </main>
</body>
</html>
