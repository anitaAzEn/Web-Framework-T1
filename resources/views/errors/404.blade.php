@extends('layout')

@section('title', 'Page Not Found')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[60vh] text-center">
    <h1 class="text-8xl font-extrabold text-red-500 mb-4">404</h1>
    <h2 class="text-2xl font-semibold mb-3">Oops! Page Not Found 😢</h2>
    <p class="text-gray-600 mb-8">
        The page you're looking for doesn't exist or has been moved.
    </p>
    <a href="/" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
        Back to Home
    </a>
</div>
@endsection
