@extends('layouts.auth')

@section('title', 'Register | ClassCart POS')
@section('eyebrow', 'Register')
@section('heading', 'Create your store account')
@section('subheading', 'Start organizing school supplies, checkout activity, and product stock in one simple dashboard.')

@section('content')
    <form action="{{ route('register') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="text-sm font-extrabold text-[#243047]">Name</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                autofocus
                class="mt-2 min-h-14 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
                placeholder="Your name"
            >
            @error('name')
                <p class="mt-2 text-sm font-semibold text-[#ba4a2a]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="text-sm font-extrabold text-[#243047]">Email address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                class="mt-2 min-h-14 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
                placeholder="store@email.com"
            >
            @error('email')
                <p class="mt-2 text-sm font-semibold text-[#ba4a2a]">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="text-sm font-extrabold text-[#243047]">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    class="mt-2 min-h-14 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
                    placeholder="Minimum 8 characters"
                >
                @error('password')
                    <p class="mt-2 text-sm font-semibold text-[#ba4a2a]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="text-sm font-extrabold text-[#243047]">Confirm password</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    class="mt-2 min-h-14 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
                    placeholder="Repeat password"
                >
            </div>
        </div>

        <button type="submit" class="min-h-14 w-full rounded-full bg-[#f47b3f] px-6 font-extrabold text-white shadow-lg shadow-[#f47b3f]/20 transition hover:bg-[#df6733]">
            Register
        </button>
    </form>

    <p class="mt-6 text-center text-sm font-semibold text-[#596579]">
        Already have an account?
        <a href="{{ route('login') }}" class="font-extrabold text-[#f47b3f] hover:text-[#df6733]">Login</a>
    </p>
@endsection
