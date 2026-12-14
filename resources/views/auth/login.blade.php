
@extends('layouts.app')

@section('content')

<div class="min-h-[70vh] flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md bg-white rounded-xl shadow-md border border-gray-200 p-6 sm:p-8">

        {{-- Heading --}}
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900">
                Login
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Sign in to your Training Institute account
            </p>
        </div>

        {{-- Login Form --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-5">

            @csrf

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter your email"
                >

                @error('email')
                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter your password"
                >
            </div>

            {{-- Login Button --}}
            <button
                type="submit"
                class="w-full bg-blue-600 text-white font-semibold py-3 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200"
            >
                Login
            </button>

        </form>

        {{-- Registration Link --}}
        <p class="text-center text-sm text-gray-600 mt-6">
            Don't have an account?

            <a href="{{ route('register') }}"
               class="font-semibold text-blue-600 hover:text-blue-800">
                Register
            </a>
        </p>

    </div>

</div>

@endsection
