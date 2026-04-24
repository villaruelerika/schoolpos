<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'ClassCart POS')</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#fff8ed] font-sans text-[#243047] antialiased">
        <div class="min-h-screen px-5 py-6 sm:px-6 lg:px-8">
            <header class="mx-auto flex max-w-6xl items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-[#9ed8ff] text-[#243047] shadow-sm">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="m4 17.5-.5 3 3-.5L18.7 7.8a2.1 2.1 0 0 0 0-3l-.5-.5a2.1 2.1 0 0 0-3 0L4 15.5v2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                            <path d="m13.8 5.7 4.5 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span class="text-lg font-extrabold">ClassCart POS</span>
                </a>

                <a href="{{ route('home') }}" class="rounded-full border border-[#c9d9e3] bg-white px-4 py-2 text-sm font-bold text-[#243047] shadow-sm transition hover:bg-[#eef8ff]">
                    Back to landing
                </a>
            </header>

            <main class="mx-auto grid max-w-6xl items-center gap-10 py-12 lg:grid-cols-[0.9fr_1.1fr] lg:py-20">
                <section class="hidden rounded-[2rem] bg-[#dff2ff] p-6 shadow-2xl shadow-[#8abce0]/20 lg:block">
                    <div class="rounded-[1.5rem] bg-white p-6">
                        <p class="text-sm font-extrabold uppercase text-[#f47b3f]">School supply ready</p>
                        <h1 class="mt-4 text-4xl font-extrabold leading-tight">Fast checkout for the first day rush.</h1>
                        <p class="mt-4 leading-7 text-[#596579]">
                            Sign in to manage products, check low stock, and keep every notebook, pen, and art kit organized.
                        </p>

                        <div class="mt-8 grid grid-cols-3 gap-3">
                            <div class="rounded-2xl bg-[#eef8ff] p-4">
                                <span class="block h-12 rounded-xl bg-[#8fd3ff]"></span>
                                <p class="mt-3 text-xs font-bold text-[#687386]">Books</p>
                            </div>
                            <div class="rounded-2xl bg-[#fff0df] p-4">
                                <span class="block h-12 rounded-xl bg-[#f7a66f]"></span>
                                <p class="mt-3 text-xs font-bold text-[#687386]">Pens</p>
                            </div>
                            <div class="rounded-2xl bg-[#ffe6ef] p-4">
                                <span class="block h-12 rounded-xl bg-[#ff9fbb]"></span>
                                <p class="mt-3 text-xs font-bold text-[#687386]">Kits</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="rounded-[2rem] bg-white p-6 shadow-xl shadow-[#8abce0]/15 ring-1 ring-[#ebedf0] sm:p-8">
                    <p class="text-sm font-extrabold uppercase text-[#f47b3f]">@yield('eyebrow')</p>
                    <h1 class="mt-3 text-3xl font-extrabold leading-tight sm:text-4xl">@yield('heading')</h1>
                    <p class="mt-3 leading-7 text-[#596579]">@yield('subheading')</p>

                    @if (session('success'))
                        <div class="mt-6 rounded-2xl border border-[#bdecc8] bg-[#effaf2] px-4 py-3 text-sm font-semibold text-[#2f7a44]">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mt-6 rounded-2xl border border-[#ffc6b7] bg-[#fff0ec] px-4 py-3 text-sm font-semibold text-[#ba4a2a]">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6 rounded-2xl border border-[#ffc6b7] bg-[#fff0ec] px-4 py-3 text-sm font-semibold text-[#ba4a2a]">
                            Please check the form and try again.
                        </div>
                    @endif

                    <div class="mt-8">
                        @yield('content')
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
