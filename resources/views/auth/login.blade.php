@extends('layouts.test')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex flex-col justify-center items-center bg-white p-5">
    <!-- Form Container -->
    <div class="w-full max-w-md text-center">
        <h2 class="text-2xl font-semibold mb-2 uppercase tracking-wide text-[rgb(0,38,0)]">Login</h2>
        <p class="text-sm text-[rgba(54,54,54,0.68)] mb-6">If you have an account, please login.</p>

        <!-- Session Status -->
        @if(session('status'))
            <div class="mb-4 text-green-600 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div class="text-right">
                <label for="email" class="block mb-2 text-sm font-medium text-[rgb(0,38,0)]">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email"
                    placeholder="Enter your email" 
                    value="{{ old('email') }}"
                    required
                    class="w-full p-3 border border-[rgb(0,38,0)] text-right text-gray-700 
                           focus:outline-none focus:border-[rgba(0,38,0,0.3)] bg-white transition" 
                />
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="text-right">
                <label for="password" class="block mb-2 text-sm font-medium text-[rgb(0,38,0)]">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password"
                    placeholder="Enter your password" 
                    required
                    class="w-full p-3 border border-[rgb(0,38,0)] text-right text-gray-700 
                           focus:outline-none focus:border-[rgba(0,38,0,0.3)] bg-white transition" 
                />
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="block mt-4 text-right">
                <label for="remember_me" class="inline-flex items-center">
                    <input 
                        id="remember_me" 
                        type="checkbox" 
                        name="remember" 
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    >
                    <span class="ms-2 text-sm text-gray-600">Remember me</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                class="w-full py-3 bg-[rgb(0,38,0)] text-white font-semibold uppercase tracking-wide 
                       hover:bg-white hover:border-[rgb(0,38,0)] border hover:text-[rgb(0,38,0)] transition duration-500">
                Log in
            </button>

        </form>

        <!-- Links -->
        <div class="mt-6 text-sm text-gray-500 flex flex-col items-center gap-2 text-center">
            <span>
                Don’t have an account? 
                <a href="{{ route('register') }}" class="hover:text-gray-800 underline">Create an account</a>
            </span>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="hover:text-gray-800 underline">Forgot your password?</a>
            @endif
        </div>
    </div>
</div>
@endsection
