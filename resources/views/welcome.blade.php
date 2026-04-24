<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>School Supplies POS</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#fff8ed] font-sans text-[#243047] antialiased">
        <div class="min-h-screen overflow-hidden">
            <header id="home" class="relative z-20">
                <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-6 lg:px-8" aria-label="Main navigation">
                    <a href="#home" class="flex items-center gap-3">
                        <span class="flex size-11 items-center justify-center rounded-2xl bg-[#9ed8ff] text-[#243047] shadow-sm">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m4 17.5-.5 3 3-.5L18.7 7.8a2.1 2.1 0 0 0 0-3l-.5-.5a2.1 2.1 0 0 0-3 0L4 15.5v2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                <path d="m13.8 5.7 4.5 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </span>
                        <span class="text-lg font-extrabold text-[#243047]">ClassCart POS</span>
                    </a>

                    <div class="hidden items-center gap-8 text-sm font-semibold text-[#566172] lg:flex">
                        <a href="#home" class="transition hover:text-[#f47b3f]">Home</a>
                        <a href="#about" class="transition hover:text-[#f47b3f]">About</a>
                        <a href="#products" class="transition hover:text-[#f47b3f]">Products</a>
                        <a href="#team" class="transition hover:text-[#f47b3f]">Team</a>
                        <a href="#pricing" class="transition hover:text-[#f47b3f]">Pricing</a>
                        <a href="#contact" class="transition hover:text-[#f47b3f]">Contact</a>
                    </div>

                    <div class="hidden items-center gap-3 lg:flex">
                        <a href="{{ route('register') }}" class="rounded-full bg-[#243047] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-[#34415d]">
                            Sign Up
                        </a>
                    </div>

                    <button
                        type="button"
                        id="menu-toggle"
                        class="inline-flex size-11 items-center justify-center rounded-full border border-[#d8e4ea] bg-white text-[#243047] shadow-sm lg:hidden"
                        aria-controls="mobile-menu"
                        aria-expanded="false"
                    >
                        <span class="sr-only">Open menu</span>
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </button>
                </nav>

                <div id="mobile-menu" class="mx-5 hidden rounded-3xl border border-[#d8e4ea] bg-white px-5 py-4 shadow-xl shadow-[#88bde5]/10 lg:hidden">
                    <div class="grid gap-3 text-sm font-semibold text-[#566172]">
                        <a href="#home" class="rounded-2xl px-3 py-2 hover:bg-[#eef8ff]">Home</a>
                        <a href="#about" class="rounded-2xl px-3 py-2 hover:bg-[#eef8ff]">About</a>
                        <a href="#products" class="rounded-2xl px-3 py-2 hover:bg-[#eef8ff]">Products</a>
                        <a href="#team" class="rounded-2xl px-3 py-2 hover:bg-[#eef8ff]">Team</a>
                        <a href="#pricing" class="rounded-2xl px-3 py-2 hover:bg-[#eef8ff]">Pricing</a>
                        <a href="#contact" class="rounded-2xl px-3 py-2 hover:bg-[#eef8ff]">Contact</a>
                        <a href="{{ route('register') }}" class="mt-2 rounded-full bg-[#243047] px-4 py-3 text-center font-bold text-white">Sign Up</a>
                    </div>
                </div>
            </header>

            <main>
                <section class="relative px-5 pb-20 pt-10 sm:px-6 lg:px-8 lg:pb-28 lg:pt-16">
                    <div class="mx-auto grid max-w-7xl items-center gap-14 lg:grid-cols-[1.02fr_0.98fr]">
                        <div>
                            <div class="inline-flex items-center gap-2 rounded-full border border-[#ffd3ad] bg-white px-4 py-2 text-sm font-bold text-[#e5652e] shadow-sm">
                                <span class="size-2 rounded-full bg-[#f47b3f]"></span>
                                Back-to-school sales made simple
                            </div>

                            <h1 class="mt-7 max-w-3xl text-5xl font-extrabold leading-[1.02] text-[#243047] sm:text-6xl lg:text-7xl">
                                It's School Time!
                            </h1>

                            <p class="mt-6 max-w-2xl text-lg leading-8 text-[#596579]">
                                Run your school supplies store with a cheerful POS built for fast checkout, accurate inventory, barcode scanning, and clear daily sales reports.
                            </p>

                            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-[#f47b3f] px-7 py-4 text-base font-extrabold text-white shadow-lg shadow-[#f47b3f]/20 transition hover:-translate-y-0.5 hover:bg-[#df6733]">
                                    Get Started
                                </a>
                                <a href="#about" class="inline-flex items-center justify-center rounded-full border border-[#c9d9e3] bg-white px-7 py-4 text-base font-extrabold text-[#243047] shadow-sm transition hover:-translate-y-0.5 hover:border-[#9ed8ff] hover:bg-[#eef8ff]">
                                    Read More
                                </a>
                            </div>

                            <div class="mt-10 grid max-w-2xl grid-cols-3 gap-3 text-center sm:gap-4">
                                <div class="rounded-3xl bg-white px-3 py-4 shadow-sm ring-1 ring-[#ebedf0]">
                                    <p class="text-2xl font-extrabold text-[#243047]">2.5s</p>
                                    <p class="mt-1 text-xs font-semibold text-[#687386]">Quick scan</p>
                                </div>
                                <div class="rounded-3xl bg-white px-3 py-4 shadow-sm ring-1 ring-[#ebedf0]">
                                    <p class="text-2xl font-extrabold text-[#243047]">99%</p>
                                    <p class="mt-1 text-xs font-semibold text-[#687386]">Stock clarity</p>
                                </div>
                                <div class="rounded-3xl bg-white px-3 py-4 shadow-sm ring-1 ring-[#ebedf0]">
                                    <p class="text-2xl font-extrabold text-[#243047]">24/7</p>
                                    <p class="mt-1 text-xs font-semibold text-[#687386]">Cloud access</p>
                                </div>
                            </div>
                        </div>

                        <div class="relative mx-auto w-full max-w-xl">
                            <div class="absolute left-8 top-2 h-20 w-20 -rotate-12 rounded-[1.75rem] bg-[#ffcfdd]"></div>
                            <div class="absolute bottom-10 right-3 h-24 w-24 rotate-12 rounded-full bg-[#bdecc8]"></div>

                            <div class="relative rounded-[2rem] border border-white bg-[#dff2ff] p-4 shadow-2xl shadow-[#8abce0]/30 sm:p-6">
                                <div class="rounded-[1.5rem] bg-white p-4 shadow-sm sm:p-5">
                                    <div class="flex items-center justify-between gap-4 border-b border-[#edf1f4] pb-4">
                                        <div>
                                            <p class="text-xs font-bold uppercase text-[#7f8ca0]">Today at the counter</p>
                                            <p class="mt-1 text-2xl font-extrabold text-[#243047]">PHP 18,420</p>
                                        </div>
                                        <div class="rounded-2xl bg-[#fff0df] px-4 py-3 text-right">
                                            <p class="text-xs font-bold text-[#db743d]">Orders</p>
                                            <p class="text-xl font-extrabold text-[#243047]">128</p>
                                        </div>
                                    </div>

                                    <div class="mt-5 grid gap-4 sm:grid-cols-[1.2fr_0.8fr]">
                                        <div class="rounded-[1.25rem] bg-[#f8fbfc] p-4">
                                            <div class="flex items-center justify-between">
                                                <p class="text-sm font-extrabold text-[#243047]">Inventory</p>
                                                <span class="rounded-full bg-[#dff7e5] px-3 py-1 text-xs font-bold text-[#378750]">Live</span>
                                            </div>
                                            <div class="mt-5 space-y-4">
                                                <div>
                                                    <div class="mb-2 flex justify-between text-xs font-bold text-[#687386]">
                                                        <span>Notebooks</span>
                                                        <span>84%</span>
                                                    </div>
                                                    <div class="h-3 rounded-full bg-[#e6edf2]">
                                                        <div class="h-3 w-[84%] rounded-full bg-[#8fd3ff]"></div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="mb-2 flex justify-between text-xs font-bold text-[#687386]">
                                                        <span>Pencils</span>
                                                        <span>71%</span>
                                                    </div>
                                                    <div class="h-3 rounded-full bg-[#e6edf2]">
                                                        <div class="h-3 w-[71%] rounded-full bg-[#f7a66f]"></div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="mb-2 flex justify-between text-xs font-bold text-[#687386]">
                                                        <span>Art kits</span>
                                                        <span>63%</span>
                                                    </div>
                                                    <div class="h-3 rounded-full bg-[#e6edf2]">
                                                        <div class="h-3 w-[63%] rounded-full bg-[#9fe0ae]"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="rounded-[1.25rem] bg-[#243047] p-4 text-white">
                                            <div class="flex items-center justify-between">
                                                <p class="text-sm font-extrabold">Receipt</p>
                                                <span class="rounded-full bg-white/10 px-2.5 py-1 text-xs font-bold">POS</span>
                                            </div>
                                            <div class="mt-5 space-y-3 text-xs font-semibold text-white/75">
                                                <div class="flex justify-between gap-3"><span>Notebook x3</span><span>PHP 225</span></div>
                                                <div class="flex justify-between gap-3"><span>Ballpen x6</span><span>PHP 90</span></div>
                                                <div class="flex justify-between gap-3"><span>Crayons</span><span>PHP 145</span></div>
                                            </div>
                                            <div class="mt-5 border-t border-white/15 pt-4">
                                                <div class="flex justify-between text-sm font-extrabold"><span>Total</span><span>PHP 460</span></div>
                                            </div>
                                            <div class="mt-5 flex h-10 items-center justify-center rounded-xl bg-[#f47b3f] text-xs font-extrabold">PAID</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="absolute -right-4 -top-7 rounded-3xl bg-white px-4 py-3 shadow-xl shadow-[#8abce0]/25 ring-1 ring-[#edf1f4] sm:-right-8">
                                    <div class="flex items-center gap-3">
                                        <div class="relative size-12 rounded-full bg-[#f35f4c]">
                                            <span class="absolute -top-2 left-6 h-5 w-3 rotate-45 rounded-full bg-[#5fae6c]"></span>
                                            <span class="absolute left-4 top-4 size-4 rounded-full bg-white/35"></span>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-[#687386]">Fresh stock</p>
                                            <p class="text-sm font-extrabold text-[#243047]">Apple erasers</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="absolute -bottom-6 -left-4 rounded-3xl bg-white px-4 py-3 shadow-xl shadow-[#8abce0]/25 ring-1 ring-[#edf1f4] sm:-left-8">
                                    <div class="flex items-end gap-2">
                                        <span class="h-14 w-8 rounded-md bg-[#8fd3ff]"></span>
                                        <span class="h-11 w-8 rounded-md bg-[#f7a66f]"></span>
                                        <span class="h-16 w-8 rounded-md bg-[#ffcfdd]"></span>
                                        <div class="ml-2">
                                            <p class="text-xs font-bold text-[#687386]">Books</p>
                                            <p class="text-sm font-extrabold text-[#243047]">842 left</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="absolute -bottom-9 right-12 hidden rotate-6 rounded-2xl bg-[#fff4c7] px-5 py-3 shadow-xl shadow-[#8abce0]/20 ring-1 ring-[#f2e6af] sm:block">
                                    <div class="flex gap-1">
                                        <span class="h-8 w-1 rounded-full bg-[#243047]"></span>
                                        <span class="h-8 w-2 rounded-full bg-[#243047]"></span>
                                        <span class="h-8 w-1 rounded-full bg-[#243047]"></span>
                                        <span class="h-8 w-3 rounded-full bg-[#243047]"></span>
                                        <span class="h-8 w-1 rounded-full bg-[#243047]"></span>
                                        <span class="h-8 w-2 rounded-full bg-[#243047]"></span>
                                        <span class="h-8 w-1 rounded-full bg-[#243047]"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="about" class="bg-white px-5 py-20 sm:px-6 lg:px-8">
                    <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[0.9fr_1.1fr]">
                        <div>
                            <p class="text-sm font-extrabold uppercase text-[#f47b3f]">About ClassCart</p>
                            <h2 class="mt-4 text-3xl font-extrabold leading-tight text-[#243047] sm:text-4xl">
                                A POS made for busy school supply counters.
                            </h2>
                        </div>
                        <p class="text-lg leading-8 text-[#596579]">
                            ClassCart keeps checkout lines moving during enrollment season, tracks every notebook and pencil pack, and gives owners a clear picture of sales from one calm dashboard.
                        </p>
                    </div>
                </section>

                <section id="products" class="bg-[#eef8ff] px-5 py-20 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        <div class="max-w-2xl">
                            <p class="text-sm font-extrabold uppercase text-[#f47b3f]">Products</p>
                            <h2 class="mt-4 text-3xl font-extrabold leading-tight text-[#243047] sm:text-4xl">
                                Everything your store needs at checkout.
                            </h2>
                        </div>

                        <div class="mt-12 grid gap-5 md:grid-cols-3">
                            <article class="rounded-[1.75rem] bg-white p-7 shadow-sm ring-1 ring-[#dcecf5]">
                                <div class="flex size-14 items-center justify-center rounded-2xl bg-[#dff7e5] text-[#378750]">
                                    <svg class="size-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                        <path d="M4 7.5 12 12l8-4.5M12 12v9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <h3 class="mt-6 text-xl font-extrabold text-[#243047]">Inventory Control</h3>
                                <p class="mt-3 leading-7 text-[#596579]">Monitor supplies by category, spot low-stock items, and prepare purchase lists before shelves run empty.</p>
                            </article>

                            <article class="rounded-[1.75rem] bg-white p-7 shadow-sm ring-1 ring-[#dcecf5]">
                                <div class="flex size-14 items-center justify-center rounded-2xl bg-[#fff0df] text-[#db743d]">
                                    <svg class="size-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M4 19V5M4 19h16M8 16v-5M12 16V8M16 16v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <h3 class="mt-6 text-xl font-extrabold text-[#243047]">Sales Tracking</h3>
                                <p class="mt-3 leading-7 text-[#596579]">Review daily revenue, best-selling items, cashier activity, and seasonal demand without spreadsheet cleanup.</p>
                            </article>

                            <article class="rounded-[1.75rem] bg-white p-7 shadow-sm ring-1 ring-[#dcecf5]">
                                <div class="flex size-14 items-center justify-center rounded-2xl bg-[#ffe6ef] text-[#d8476b]">
                                    <svg class="size-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 5v14M8 5v14M12 5v14M16 5v14M19 5v14" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                        <path d="M3 7V4.5A1.5 1.5 0 0 1 4.5 3H7M17 3h2.5A1.5 1.5 0 0 1 21 4.5V7M21 17v2.5a1.5 1.5 0 0 1-1.5 1.5H17M7 21H4.5A1.5 1.5 0 0 1 3 19.5V17" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </div>
                                <h3 class="mt-6 text-xl font-extrabold text-[#243047]">Barcode Scanning</h3>
                                <p class="mt-3 leading-7 text-[#596579]">Scan notebooks, folders, art kits, and uniforms quickly with item lookup that keeps checkout consistent.</p>
                            </article>
                        </div>
                    </div>
                </section>

                <section id="team" class="bg-[#fff8ed] px-5 py-20 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        <div class="mx-auto max-w-2xl text-center">
                            <p class="text-sm font-extrabold uppercase text-[#f47b3f]">Our Team</p>
                            <h2 class="mt-4 text-3xl font-extrabold leading-tight text-[#243047] sm:text-4xl">
                                The people behind ClassCart POS.
                            </h2>
                            <p class="mt-4 leading-7 text-[#596579]">
                                A focused team building a clean, practical school supplies POS experience.
                            </p>
                        </div>

                        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            <article class="rounded-[1.75rem] bg-white p-6 text-center shadow-sm ring-1 ring-[#ebedf0]">
                                <div class="mx-auto flex size-20 items-center justify-center rounded-[1.5rem] bg-[#dff2ff] text-2xl font-extrabold text-[#243047]">
                                    EV
                                </div>
                                <h3 class="mt-5 text-lg font-extrabold text-[#243047]">Erika O. Villaruel</h3>
                                <p class="mt-2 rounded-full bg-[#fff0df] px-4 py-2 text-sm font-bold text-[#db743d]">Lead Developer</p>
                            </article>

                            <article class="rounded-[1.75rem] bg-white p-6 text-center shadow-sm ring-1 ring-[#ebedf0]">
                                <div class="mx-auto flex size-20 items-center justify-center rounded-[1.5rem] bg-[#fff0df] text-2xl font-extrabold text-[#243047]">
                                    AS
                                </div>
                                <h3 class="mt-5 text-lg font-extrabold text-[#243047]">Alfred G. Supida</h3>
                                <p class="mt-2 rounded-full bg-[#eef8ff] px-4 py-2 text-sm font-bold text-[#2687c9]">UI/UX Designer</p>
                            </article>

                            <article class="rounded-[1.75rem] bg-white p-6 text-center shadow-sm ring-1 ring-[#ebedf0]">
                                <div class="mx-auto flex size-20 items-center justify-center rounded-[1.5rem] bg-[#dff7e5] text-2xl font-extrabold text-[#243047]">
                                    KA
                                </div>
                                <h3 class="mt-5 text-lg font-extrabold text-[#243047]">Katherine Joyce F. Alfonso</h3>
                                <p class="mt-2 rounded-full bg-[#dff7e5] px-4 py-2 text-sm font-bold text-[#378750]">Database Administrator</p>
                            </article>

                            <article class="rounded-[1.75rem] bg-white p-6 text-center shadow-sm ring-1 ring-[#ebedf0]">
                                <div class="mx-auto flex size-20 items-center justify-center rounded-[1.5rem] bg-[#ffe6ef] text-2xl font-extrabold text-[#243047]">
                                    JA
                                </div>
                                <h3 class="mt-5 text-lg font-extrabold text-[#243047]">Johnphil R. Arreco</h3>
                                <p class="mt-2 rounded-full bg-[#ffe6ef] px-4 py-2 text-sm font-bold text-[#d8476b]">Database Administrator</p>
                            </article>
                        </div>
                    </div>
                </section>

                <section id="pricing" class="bg-[#fff8ed] px-5 py-20 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        <div class="mx-auto max-w-2xl text-center">
                            <p class="text-sm font-extrabold uppercase text-[#f47b3f]">Pricing</p>
                            <h2 class="mt-4 text-3xl font-extrabold leading-tight text-[#243047] sm:text-4xl">
                                Simple plans for growing stores.
                            </h2>
                        </div>

                        <div class="mt-12 grid gap-5 lg:grid-cols-3">
                            <article class="rounded-[1.75rem] bg-white p-7 shadow-sm ring-1 ring-[#ebedf0]">
                                <h3 class="text-xl font-extrabold text-[#243047]">Starter</h3>
                                <p class="mt-3 text-[#596579]">For small counters getting organized.</p>
                                <div class="mt-7 flex items-end gap-1">
                                    <span class="text-3xl font-extrabold text-[#243047] sm:text-4xl">PHP 899</span>
                                    <span class="pb-1 font-semibold text-[#687386]">/mo</span>
                                </div>
                                <ul class="mt-7 space-y-3 text-sm font-semibold text-[#596579]">
                                    <li>Single register</li>
                                    <li>Basic inventory</li>
                                    <li>Daily sales summary</li>
                                </ul>
                                <a href="{{ route('register') }}" class="mt-8 inline-flex w-full justify-center rounded-full border border-[#c9d9e3] px-5 py-3 font-extrabold text-[#243047] transition hover:bg-[#eef8ff]">Choose Starter</a>
                            </article>

                            <article class="rounded-[1.75rem] bg-[#243047] p-7 text-white shadow-xl shadow-[#243047]/15">
                                <div class="flex items-center justify-between gap-3">
                                    <h3 class="text-xl font-extrabold">Campus</h3>
                                    <span class="rounded-full bg-[#f47b3f] px-3 py-1 text-xs font-extrabold">Popular</span>
                                </div>
                                <p class="mt-3 text-white/75">For stores with peak-season volume.</p>
                                <div class="mt-7 flex items-end gap-1">
                                    <span class="text-3xl font-extrabold sm:text-4xl">PHP 1,899</span>
                                    <span class="pb-1 font-semibold text-white/70">/mo</span>
                                </div>
                                <ul class="mt-7 space-y-3 text-sm font-semibold text-white/75">
                                    <li>Up to 3 registers</li>
                                    <li>Barcode scanning</li>
                                    <li>Cashier reports</li>
                                </ul>
                                <a href="{{ route('register') }}" class="mt-8 inline-flex w-full justify-center rounded-full bg-[#f47b3f] px-5 py-3 font-extrabold text-white transition hover:bg-[#df6733]">Choose Campus</a>
                            </article>

                            <article class="rounded-[1.75rem] bg-white p-7 shadow-sm ring-1 ring-[#ebedf0]">
                                <h3 class="text-xl font-extrabold text-[#243047]">District</h3>
                                <p class="mt-3 text-[#596579]">For multi-branch school retailers.</p>
                                <div class="mt-7 flex items-end gap-1">
                                    <span class="text-4xl font-extrabold text-[#243047]">Custom</span>
                                </div>
                                <ul class="mt-7 space-y-3 text-sm font-semibold text-[#596579]">
                                    <li>Multiple branches</li>
                                    <li>Advanced analytics</li>
                                    <li>Priority onboarding</li>
                                </ul>
                                <a href="#contact" class="mt-8 inline-flex w-full justify-center rounded-full border border-[#c9d9e3] px-5 py-3 font-extrabold text-[#243047] transition hover:bg-[#eef8ff]">Contact Sales</a>
                            </article>
                        </div>
                    </div>
                </section>

                <section id="contact" class="bg-white px-5 py-20 sm:px-6 lg:px-8">
                    <div class="mx-auto grid max-w-7xl gap-10 rounded-[2rem] bg-[#eef8ff] p-6 sm:p-8 lg:grid-cols-[1fr_0.8fr] lg:p-10">
                        <div>
                            <p class="text-sm font-extrabold uppercase text-[#f47b3f]">Contact</p>
                            <h2 class="mt-4 text-3xl font-extrabold leading-tight text-[#243047] sm:text-4xl">
                                Ready for a smoother school rush?
                            </h2>
                            <p class="mt-4 max-w-2xl leading-7 text-[#596579]">
                                Tell us about your store and we will help set up the right checkout, inventory, and reporting workflow.
                            </p>
                        </div>
                        <form class="grid gap-3">
                            <label class="sr-only" for="email">Email address</label>
                            <input id="email" type="email" placeholder="store@email.com" class="min-h-14 rounded-full border border-[#c9d9e3] bg-white px-5 font-semibold text-[#243047] outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30">
                            <button type="button" class="min-h-14 rounded-full bg-[#243047] px-6 font-extrabold text-white transition hover:bg-[#34415d]">
                                Request Demo
                            </button>
                        </form>
                    </div>
                </section>
            </main>

            <footer class="bg-[#243047] px-5 py-10 text-white sm:px-6 lg:px-8">
                <div class="mx-auto flex max-w-7xl flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-lg font-extrabold">ClassCart POS</p>
                        <p class="mt-2 text-sm text-white/65">School supplies sales, inventory, and checkout in one friendly system.</p>
                    </div>
                    <div class="flex flex-wrap gap-5 text-sm font-semibold text-white/70">
                        <a href="#about" class="hover:text-white">About</a>
                        <a href="#products" class="hover:text-white">Products</a>
                        <a href="#team" class="hover:text-white">Team</a>
                        <a href="#pricing" class="hover:text-white">Pricing</a>
                        <a href="#contact" class="hover:text-white">Contact</a>
                    </div>
                </div>
            </footer>
        </div>

        <script>
            const menuToggle = document.getElementById('menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileLinks = mobileMenu.querySelectorAll('a');

            menuToggle.addEventListener('click', () => {
                const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
                menuToggle.setAttribute('aria-expanded', String(!isExpanded));
                mobileMenu.classList.toggle('hidden');
            });

            mobileLinks.forEach((link) => {
                link.addEventListener('click', () => {
                    menuToggle.setAttribute('aria-expanded', 'false');
                    mobileMenu.classList.add('hidden');
                });
            });
        </script>
    </body>
</html>
