@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <h1 class="text-3xl font-bold mb-4">Dashboard</h1>
            <p class="text-gray-700">Welcome, {{ Auth::user()->name }}! You are logged in.</p>
            
            <div class="mt-6">
                <h2 class="text-xl font-semibold mb-2">Your Account Information</h2>
                <div class="bg-gray-50 p-4 rounded">
                    <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <p><strong>Member Since:</strong> {{ Auth::user()->created_at->format('F j, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
