@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto text-center py-20">
    <h1 class="text-5xl font-bold text-gray-800 mb-4">Welcome to Laravel Auth App</h1>
    <p class="text-xl text-gray-600 mb-8">A simple authentication system built with Laravel</p>
    
    <div class="space-x-4">
        @guest
            <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg inline-block">
                Login
            </a>
            <a href="{{ route('register') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg inline-block">
                Register
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg inline-block">
                Go to Dashboard
            </a>
        @endguest
    </div>

    <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-bold mb-2">🔐 Secure Authentication</h3>
            <p class="text-gray-600">Built with Laravel's robust authentication system</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-bold mb-2">👤 User Management</h3>
            <p class="text-gray-600">Register, login, and manage user sessions</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-bold mb-2">🎨 Modern UI</h3>
            <p class="text-gray-600">Clean and responsive design with Tailwind CSS</p>
        </div>
    </div>
</div>
@endsection
