@extends('layouts.dashboard')

@section('title', 'Dashboard | ClassCart POS')
@section('eyebrow', 'Dashboard')
@section('page-title', 'Hello, ' . auth()->user()->name . '!')
@section('page-subtitle', 'Here is a quick view of your school supplies store.')

@section('content')
    <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-[1.75rem] bg-white p-6 shadow-sm ring-1 ring-[#ebedf0]">
            <div class="flex items-center justify-between gap-4">
                <p class="text-sm font-extrabold text-[#687386]">Total Products</p>
                <span class="flex size-11 items-center justify-center rounded-2xl bg-[#eef8ff] text-[#2687c9]">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                        <path d="M4 7.5 12 12l8-4.5M12 12v9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>
            <p class="mt-6 text-4xl font-extrabold">{{ number_format($totalProducts) }}</p>
        </article>

        <article class="rounded-[1.75rem] bg-white p-6 shadow-sm ring-1 ring-[#ebedf0]">
            <div class="flex items-center justify-between gap-4">
                <p class="text-sm font-extrabold text-[#687386]">Total Categories</p>
                <span class="flex size-11 items-center justify-center rounded-2xl bg-[#fff0df] text-[#db743d]">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 5h6v6H5V5ZM13 5h6v6h-6V5ZM5 13h6v6H5v-6ZM13 13h6v6h-6v-6Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>
            <p class="mt-6 text-4xl font-extrabold">{{ number_format($totalCategories) }}</p>
        </article>

        <article class="rounded-[1.75rem] bg-white p-6 shadow-sm ring-1 ring-[#ebedf0]">
            <div class="flex items-center justify-between gap-4">
                <p class="text-sm font-extrabold text-[#687386]">Total Sales</p>
                <span class="flex size-11 items-center justify-center rounded-2xl bg-[#dff7e5] text-[#378750]">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 19V5M4 19h16M8 16v-5M12 16V8M16 16v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>
            <p class="mt-6 text-4xl font-extrabold">PHP {{ number_format($totalSales, 2) }}</p>
        </article>

        <article class="rounded-[1.75rem] bg-white p-6 shadow-sm ring-1 ring-[#ebedf0]">
            <div class="flex items-center justify-between gap-4">
                <p class="text-sm font-extrabold text-[#687386]">Low Stock Items</p>
                <span class="flex size-11 items-center justify-center rounded-2xl bg-[#ffe6ef] text-[#d8476b]">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 9v4M12 17h.01M10.3 4.7 2.7 18a1.5 1.5 0 0 0 1.3 2.2h16a1.5 1.5 0 0 0 1.3-2.2L13.7 4.7a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>
            <p class="mt-6 text-4xl font-extrabold">{{ number_format($lowStockItems) }}</p>
        </article>
    </section>

    <section class="mt-8 rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-[#ebedf0]">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold">Recent Products</h2>
                <p class="mt-1 text-sm font-semibold text-[#687386]">Latest school supplies added to inventory.</p>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex justify-center rounded-full bg-[#243047] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#34415d]">
                View Products
            </a>
        </div>

        <div class="mt-6 overflow-hidden rounded-[1.25rem] border border-[#ebedf0]">
            <table class="min-w-full divide-y divide-[#ebedf0]">
                <thead class="bg-[#f8fbfc]">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase text-[#687386]">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase text-[#687386]">Category</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase text-[#687386]">Stock</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ebedf0] bg-white">
                    @forelse ($recentProducts as $product)
                        <tr>
                            <td class="px-4 py-4 text-sm font-bold">{{ $product->name }}</td>
                            <td class="px-4 py-4 text-sm text-[#596579]">{{ $product->category }}</td>
                            <td class="px-4 py-4 text-sm font-bold">{{ $product->stock }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-10 text-center text-sm font-semibold text-[#687386]">
                                No products yet. Add your first school supply item to start tracking inventory.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
