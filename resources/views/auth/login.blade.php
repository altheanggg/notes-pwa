@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4 p-8 bg-white rounded shadow">
        <h1 class="text-2xl font-bold mb-6 text-center text-maroon-800">Login</h1>
        <form method="POST" action="/">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-semibold text-gray-700">Email</label>
                <input type="email" name="email" class="w-full border border-gray-300 p-2 rounded focus:border-maroon-700 focus:ring-1 focus:ring-maroon-700" placeholder="Enter your email" value="{{ old('email') }}">
                @error('email')
                    <span class="text-maroon-800 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-6">
                <label class="block mb-1 font-semibold text-gray-700">Password</label>
                <input type="password" name="password" class="w-full border border-gray-300 p-2 rounded focus:border-maroon-700 focus:ring-1 focus:ring-maroon-700" placeholder="Enter your password">
                @error('password')
                    <span class="text-maroon-800 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="w-full bg-maroon-800 hover:bg-maroon-900 text-white px-4 py-2 rounded font-bold transition-colors">Login</button>

            <p class="mt-4 text-center">
                <a href="{{ route('register') }}" class="text-maroon-800 hover:text-maroon-900 hover:underline transition-colors">Create Account</a>
            </p>
        </form>
    </div>
</div>

@endsection
