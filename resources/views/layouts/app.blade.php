<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Rumah Sakit Mitra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gray-50">

    @include('components.navbar')

    <!-- Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        @if($message = Session::get('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded animate-bounce" role="alert">
                <p class="font-bold">✓ Berhasil!</p>
                <p class="text-sm">{{ $message }}</p>
            </div>
        @endif

        @if($message = Session::get('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded animate-bounce" role="alert">
                <p class="font-bold">✗ Error!</p>
                <p class="text-sm">{{ $message }}</p>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        @yield('content')
    </div>

    @yield('scripts')
</body>
</html>
