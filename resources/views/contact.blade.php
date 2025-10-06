@extends('layout')

@section('title', 'Contact Us')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Contact Us</h1>
    <p class="text-gray-600 mb-6">Have any questions or feedback? We’d love to hear from you.</p>

    <form class="bg-white shadow-lg rounded-xl p-8 max-w-lg mx-auto">
        <div class="mb-4">
            <label for="name" class="block mb-2 font-semibold">Full Name</label>
            <input id="name" type="text" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Your name">
        </div>
        <div class="mb-4">
            <label for="email" class="block mb-2 font-semibold">Email Address</label>
            <input id="email" type="email" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Your email">
        </div>
        <div class="mb-4">
            <label for="message" class="block mb-2 font-semibold">Message</label>
            <textarea id="message" rows="4" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Your message"></textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">Send Message</button>
    </form>
@endsection
