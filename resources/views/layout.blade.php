<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">
    <nav class="bg-gray-900 text-white">
        <div class="container mx-auto flex justify-between items-center px-6 py-4">
            <a href="/" class="text-xl font-semibold">Pandu Karir</a>
            <div class="space-x-6">
                <a href="/" class="hover:text-gray-300">Home</a>
                <a href="/about" class="hover:text-gray-300">About</a>
                <a href="/program" class="hover:text-gray-300">Program</a>
                <a href="/team" class="hover:text-gray-300">Team</a>
                <a href="/contact" class="hover:text-gray-300">Contact</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-6">
        @yield('content')
    </div>
</body>

</html>
