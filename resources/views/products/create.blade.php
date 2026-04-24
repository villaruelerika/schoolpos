@extends('layouts.dashboard')

@section('title', 'Add Product | ClassCart POS')
@section('eyebrow', 'Products')
@section('page-title', 'Add Product')
@section('page-subtitle', 'Create a new school supply item for your POS inventory.')

@section('content')
    <section class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-[#ebedf0]">
        <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
            @csrf
            @include('products._form')

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('products.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-[#c9d9e3] px-6 font-extrabold text-[#243047] transition hover:bg-[#eef8ff]">
                    Cancel
                </a>
                <button type="submit" class="min-h-12 rounded-full bg-[#f47b3f] px-6 font-extrabold text-white transition hover:bg-[#df6733]">
                    Save Product
                </button>
            </div>
        </form>
    </section>
@endsection
