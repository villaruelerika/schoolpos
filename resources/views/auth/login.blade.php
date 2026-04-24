@extends('layouts.auth')

@section('title', 'Login | ClassCart POS')
@section('eyebrow', 'Login')
@section('heading', 'Welcome back')
@section('subheading', 'Use your store account to open the dashboard and manage school supplies.')

@section('content')
    <form action="{{ route('login') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="text-sm font-extrabold text-[#243047]">Email address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="mt-2 min-h-14 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
                placeholder="store@email.com"
            >
            @error('email')
                <p class="mt-2 text-sm font-semibold text-[#ba4a2a]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="text-sm font-extrabold text-[#243047]">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                class="mt-2 min-h-14 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
                placeholder="Enter your password"
            >
            @error('password')
                <p class="mt-2 text-sm font-semibold text-[#ba4a2a]">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-3 text-sm font-semibold text-[#596579]">
            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-5 rounded border-[#c9d9e3] text-[#f47b3f] focus:ring-[#f47b3f]">
            Remember me
        </label>

        <button type="submit" class="min-h-14 w-full rounded-full bg-[#f47b3f] px-6 font-extrabold text-white shadow-lg shadow-[#f47b3f]/20 transition hover:bg-[#df6733]">
            Login
        </button>
    </form>

    <p class="mt-6 text-center text-sm font-semibold text-[#596579]">
        New to ClassCart?
        <a href="{{ route('register') }}" class="font-extrabold text-[#f47b3f] hover:text-[#df6733]">Create an account</a>
    </p>
@endsection
