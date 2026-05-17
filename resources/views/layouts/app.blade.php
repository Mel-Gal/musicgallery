<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Gallery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-white text-gray-800 font-sans antialiased">
    
    <header class="border-b border-gray-200 py-4 px-8">
        <h1 class="text-2xl font-semibold">Music Gallery</h1>
    </header>

    <main class="p-8 max-w-4xl">
        @yield('content')
    </main>

</body>
</html>