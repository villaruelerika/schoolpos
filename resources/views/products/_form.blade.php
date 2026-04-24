<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="text-sm font-extrabold text-[#243047]">Product name</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $product->name) }}"
            required
            class="mt-2 min-h-14 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
            placeholder="Notebook bundle"
        >
        @error('name')
            <p class="mt-2 text-sm font-semibold text-[#ba4a2a]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category" class="text-sm font-extrabold text-[#243047]">Category</label>
        <input
            id="category"
            name="category"
            type="text"
            value="{{ old('category', $product->category) }}"
            required
            class="mt-2 min-h-14 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
            placeholder="Paper goods"
        >
        @error('category')
            <p class="mt-2 text-sm font-semibold text-[#ba4a2a]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="price" class="text-sm font-extrabold text-[#243047]">Price</label>
        <input
            id="price"
            name="price"
            type="number"
            min="0"
            step="0.01"
            value="{{ old('price', $product->price) }}"
            required
            class="mt-2 min-h-14 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
            placeholder="125.00"
        >
        @error('price')
            <p class="mt-2 text-sm font-semibold text-[#ba4a2a]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stock" class="text-sm font-extrabold text-[#243047]">Stock</label>
        <input
            id="stock"
            name="stock"
            type="number"
            min="0"
            step="1"
            value="{{ old('stock', $product->stock) }}"
            required
            class="mt-2 min-h-14 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
            placeholder="50"
        >
        @error('stock')
            <p class="mt-2 text-sm font-semibold text-[#ba4a2a]">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="description" class="text-sm font-extrabold text-[#243047]">Description</label>
    <textarea
        id="description"
        name="description"
        rows="5"
        class="mt-2 w-full rounded-2xl border border-[#c9d9e3] bg-[#f8fbfc] px-4 py-4 font-semibold outline-none transition placeholder:text-[#98a4b3] focus:border-[#8fd3ff] focus:ring-4 focus:ring-[#8fd3ff]/30"
        placeholder="Short notes about size, color, brand, or pack count"
    >{{ old('description', $product->description) }}</textarea>
    @error('description')
        <p class="mt-2 text-sm font-semibold text-[#ba4a2a]">{{ $message }}</p>
    @enderror
</div>
