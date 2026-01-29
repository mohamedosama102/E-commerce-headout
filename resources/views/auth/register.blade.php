@extends('layouts.test')
@section('title', 'register')
@section('content')
<div class="min-h-screen flex flex-col justify-center items-center bg-white p-5">
    <!-- Form Container -->
    <div class="w-full max-w-md text-center">
        <h1 class="text-2xl font-semibold mb-2 uppercase tracking-wide text-[rgb(0,38,0)]">Create an account</h1>
        <p class="text-sm text-[rgba(54,54,54,0.68)] mb-6">Enter your information below to proceed. If you already have an account, please log in instead.</p>

        <!-- Session Status -->
        @if(session('status'))
            <div class="mb-4 text-green-600 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf
              <div class="text-right">
                <input 
                    type="name" 
                    id="name" 
                    name="name"
                    placeholder="name" 
                    value="{{ old('name') }}"
                    required
                    class="w-full p-3 border border-[rgb(0,38,0)] text-right text-gray-700 
                           focus:outline-none focus:border-[rgba(0,38,0,0.3)] bg-white transition" 
                />
                  
            </div>

            <!-- Email -->
            <div class="text-right">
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
            <div class="text-right">
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation"
                    placeholder="confirmation password" 
                    required
                    class="w-full p-3 border border-[rgb(0,38,0)] text-right text-gray-700 
                           focus:outline-none focus:border-[rgba(0,38,0,0.3)] bg-white transition" 
                />
                @error('password_confirmation')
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
                Create An Account
            </button>

        </form>

        <!-- Links -->
        <div class="mt-6 text-sm text-gray-500 flex flex-col items-center gap-2 text-center">
            <span>
                Already have an account?
                <a href="{{ route('login') }}" class="hover:text-gray-800 underline">login</a>
            </span>
        </div>
    </div>
</div>
@endsection