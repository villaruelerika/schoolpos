@extends('layouts.dashboard')

@section('title', 'Products | ClassCart POS')
@section('eyebrow', 'Products')
@section('page-title', 'Product Inventory')
@section('page-subtitle', 'Search, add, edit, and remove school supply products from your POS inventory.')

@section('content')
    <section class="rounded-[2rem] bg-white p-5 shadow-sm ring-1 ring-[#ebedf0] sm:p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <form action="{{ route('products.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">
                <label for="search" class="sr-only">Search products</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Search by name or category"
                    class="min-h-12 rounded-full border border-[#c9d9e3] bg-[#f8fbfc] px-5 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30 sm:w-80"
                >
                <button type="submit" class="min-h-12 rounded-full bg-[#243047] px-6 font-extrabold text-white transition hover:bg-[#34415d]">
                    Search
                </button>
                @if ($search !== '')
                    <a href="{{ route('products.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-[#c9d9e3] px-5 font-extrabold text-[#243047] transition hover:bg-[#eef8ff]">
                        Clear
                    </a>
                @endif
            </form>

            <a href="{{ route('products.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#f47b3f] px-6 font-extrabold text-white transition hover:bg-[#df6733]">
                Add Product
            </a>
        </div>

        <div class="mt-6 overflow-x-auto rounded-[1.25rem] border border-[#ebedf0]">
            <table class="min-w-full divide-y divide-[#ebedf0]">
                <thead class="bg-[#f8fbfc]">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase text-[#687386]">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase text-[#687386]">Category</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase text-[#687386]">Price</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase text-[#687386]">Stock</th>
                        <th class="px-4 py-3 text-left text-xs font-extrabold uppercase text-[#687386]">Description</th>
                        <th class="px-4 py-3 text-right text-xs font-extrabold uppercase text-[#687386]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ebedf0] bg-white">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-4 py-4 text-sm font-extrabold">{{ $product->name }}</td>
                            <td class="px-4 py-4 text-sm text-[#596579]">{{ $product->category }}</td>
                            <td class="px-4 py-4 text-sm font-bold">PHP {{ number_format((float) $product->price, 2) }}</td>
                            <td class="px-4 py-4 text-sm">
                                <span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $product->stock <= 10 ? 'bg-[#ffe6ef] text-[#d8476b]' : 'bg-[#dff7e5] text-[#378750]' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="max-w-xs px-4 py-4 text-sm text-[#596579]">
                                {{ $product->description ?: 'No description' }}
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('products.edit', $product) }}" class="rounded-full border border-[#c9d9e3] px-4 py-2 text-sm font-extrabold text-[#243047] transition hover:bg-[#eef8ff]">
                                        Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full bg-[#fff0ec] px-4 py-2 text-sm font-extrabold text-[#ba4a2a] transition hover:bg-[#ffd8cd]">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-14 text-center">
                                <div class="mx-auto max-w-md">
                                    <div class="mx-auto flex size-16 items-center justify-center rounded-3xl bg-[#eef8ff] text-[#2687c9]">
                                        <svg class="size-8" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                            <path d="M4 7.5 12 12l8-4.5M12 12v9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <h2 class="mt-4 text-xl font-extrabold">No products found</h2>
                                    <p class="mt-2 text-sm font-semibold text-[#687386]">
                                        Add your first item or try a different search term.
                                    </p>
                                    <a href="{{ route('products.create') }}" class="mt-5 inline-flex rounded-full bg-[#f47b3f] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#df6733]">
                                        Add Product
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </section>
@endsection
