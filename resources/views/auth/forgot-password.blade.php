@extends('layouts.test')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex flex-col justify-center items-center bg-white p-5">
    <!-- Form Container -->
    <div class="w-full max-w-md text-center">
        <h1 class="text-2xl font-semibold mb-2 uppercase tracking-wide text-[rgb(0,38,0)]">Reset your password</h1>
        <p class="text-sm text-[rgba(54,54,54,0.68)] mb-6">We will send you an email to reset your password</p>

        <!-- Session Status -->
        @if(session('status'))
            <div class="mb-4 text-green-600 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div class="text-right">
                <label for="email" class="block mb-2 text-sm font-medium text-[rgb(0,38,0)]">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email"
                    placeholder="email address" 
                    value="{{ old('email') }}"
                    required
                    class="w-full p-3 border border-[rgb(0,38,0)] text-right text-gray-700 
                           focus:outline-none focus:border-[rgba(0,38,0,0.3)] bg-white transition" 
                />
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                class="w-full py-3 bg-[rgb(0,38,0)] text-white font-semibold uppercase tracking-wide 
                       hover:bg-white hover:border-[rgb(0,38,0)] border hover:text-[rgb(0,38,0)] transition duration-500">
                Submit
            </button>

        </form>

        <!-- Links -->
        <div class="mt-6 text-sm text-gray-500 flex flex-col items-center gap-2 text-center">
            <span>
                <a href="{{ route('login') }}" class="hover:text-gray-800 underline">Cancel</a>
        </div>
    </div>
</div>
@endsection
