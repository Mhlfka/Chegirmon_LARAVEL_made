<x-app-layout>

    <div class="p-6 dark:bg-gray-900">
        <a href="{{ route('products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">
            Add Product
        </a>

        <div class="flex flex-wrap gap-2 mb-4">
            <div class="mb-4 ">
                <form method="GET" action="{{ route('products.index') }}" class="flex space-x-4 items-center">
                    <!-- Gender filter -->
                    <select name="gender" class="border rounded px-3 py-1">
                        <option value="">ALL</option>
                        <option value="MAN" {{ request('gender') == 'MAN' ? 'selected' : '' }}>MAN</option>
                        <option value="WOMAN" {{ request('gender') == 'WOMAN' ? 'selected' : '' }}>WOMAN</option>
                        <option value="KIDS" {{ request('gender') == 'KIDS' ? 'selected' : '' }}>KIDS</option>
                    </select>

                    <!-- Type filter -->
                    <select name="type" class="border rounded px-2 py-1">
                        <option value="ALL">ALL</option>
                        <option value="TORSO" {{ request('type') == 'TORSO' ? 'selected' : '' }}>TORSO</option>
                        <option value="LEGS" {{ request('type') == 'LEGS' ? 'selected' : '' }}>LEGS</option>
                        <option value="SHOES" {{ request('type') == 'SHOES' ? 'selected' : '' }}>SHOES</option>
                        <option value="ACCESSORIES" {{ request('type') == 'ACCESSORIES' ? 'selected' : '' }}>ACCESSORIES
                        </option>
                    </select>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded">Filter</button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4 text-white">
            @forelse($products as $product)
                <div class="border rounded p-4 shadow">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="product image" class="w-full h-48 object-cover mb-4 rounded">
                    @endif
                    <h3 class="font-semibold">{{ $product->brand }} {{ $product->model }}</h3>
                    <p class="text-white">Shop: {{ $product->user->name }}</p>

                    <p class="mt-2">
                        <span class="line-through text-white">${{ $product->original_price }}</span>
                        <span class="font-bold text-red-600 ml-2">${{ $product->discount_price }}</span>
                    </p>

                    <p class="text-sm text-white">Discount ends:
                        {{ \Carbon\Carbon::parse($product->discount_end)->format('d M Y') }}</p>

                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('products.edit', $product) }}" class="text-white bg-orange-600 px-4 py-2 rounded">Edit</a>

                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                            onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 bg-white px-4 py-2 rounded">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p>No products yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
