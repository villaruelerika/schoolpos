<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Dashboard | ClassCart POS')</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#fff8ed] font-sans text-[#243047] antialiased">
        <div class="min-h-screen">
            <header class="sticky top-0 z-30 border-b border-[#eadfce] bg-[#fff8ed]/95 backdrop-blur">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                    <div class="flex items-center justify-between gap-4">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                            <span class="flex size-11 items-center justify-center rounded-2xl bg-[#9ed8ff] text-[#243047] shadow-sm">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m4 17.5-.5 3 3-.5L18.7 7.8a2.1 2.1 0 0 0 0-3l-.5-.5a2.1 2.1 0 0 0-3 0L4 15.5v2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                    <path d="m13.8 5.7 4.5 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                </svg>
                            </span>
                            <span class="text-lg font-extrabold">ClassCart POS</span>
                        </a>
                    </div>

                    <nav class="flex flex-wrap items-center gap-2 text-sm font-bold">
                        <a href="{{ route('dashboard') }}" class="rounded-full px-4 py-2 transition {{ request()->routeIs('dashboard') ? 'bg-[#243047] text-white' : 'bg-white text-[#566172] hover:bg-[#eef8ff]' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('products.index') }}" class="rounded-full px-4 py-2 transition {{ request()->routeIs('products.*') ? 'bg-[#243047] text-white' : 'bg-white text-[#566172] hover:bg-[#eef8ff]' }}">
                            Products
                        </a>
                        <a href="{{ route('products.create') }}" class="rounded-full bg-[#f47b3f] px-4 py-2 text-white transition hover:bg-[#df6733]">
                            Add Product
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-full border border-[#c9d9e3] bg-white px-4 py-2 text-[#243047] transition hover:bg-[#eef8ff]">
                                Logout
                            </button>
                        </form>
                    </nav>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-5 py-8 sm:px-6 lg:px-8">
                <div class="mb-8 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="text-sm font-extrabold uppercase text-[#f47b3f]">@yield('eyebrow', 'ClassCart POS')</p>
                        <h1 class="mt-2 text-3xl font-extrabold leading-tight sm:text-4xl">@yield('page-title')</h1>
                        <p class="mt-2 max-w-2xl leading-7 text-[#596579]">@yield('page-subtitle')</p>
                    </div>
                    <div class="rounded-full bg-white px-5 py-3 text-sm font-bold text-[#596579] shadow-sm ring-1 ring-[#ebedf0]">
                        Signed in as {{ auth()->user()->name }}
                    </div>
                </div>

                @if (session('success'))
                    <div class="mb-6 rounded-2xl border border-[#bdecc8] bg-[#effaf2] px-4 py-3 text-sm font-semibold text-[#2f7a44]">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-2xl border border-[#ffc6b7] bg-[#fff0ec] px-4 py-3 text-sm font-semibold text-[#ba4a2a]">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </body>
</html>
