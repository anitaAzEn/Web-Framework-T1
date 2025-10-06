@extends('layout')

@section('title', 'Our Programs')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Our Programs</h1>
    <p class="text-gray-600 mb-6">Explore our programs designed to help you grow and build your skills.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow-md rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-2">Web Development Bootcamp</h2>
            <p>Learn full-stack web development using Laravel, React, and MySQL.</p>
        </div>
        <div class="bg-white shadow-md rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-2">UI/UX Design</h2>
            <p>Master modern design principles and tools like Figma and Tailwind CSS.</p>
        </div>
        <div class="bg-white shadow-md rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-2">Mobile App Development</h2>
            <p>Build cross-platform mobile apps using Flutter and integrate APIs easily.</p>
        </div>
    </div>
@endsection
