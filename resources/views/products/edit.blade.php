<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Product
        </h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('products.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded mb-4 inline-block">
            Back to Products
        </a>

        <!-- Display Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 text-red-600">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('products.update', $product) }}"
            enctype="multipart/form-data"class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Brand -->
            <div>
                <label class="block mb-1 text-white">Brand</label>
                <input type="text" name="brand" value="{{ old('brand', $product->brand) }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <!-- Model -->
            <div>
                <label class="block mb-1 text-white">Model</label>
                <input type="text" name="model" value="{{ old('model', $product->model) }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <!-- Gender -->
            <div>
                <label class="block mb-1 text-white">Gender</label>
                <select name="gender" class="border rounded px-3 py-2 w-full">
                    <option value="MAN" {{ old('gender', $product->gender) == 'MAN' ? 'selected' : '' }}>MAN
                    </option>
                    <option value="WOMAN" {{ old('gender', $product->gender) == 'WOMAN' ? 'selected' : '' }}>WOMAN
                    </option>
                    <option value="KIDS" {{ old('gender', $product->gender) == 'KIDS' ? 'selected' : '' }}>KIDS
                    </option>
                </select>
            </div>

            <!-- Type -->
            <div>
                <label class="block mb-1 text-white">Type</label>
                <select name="type" class="border rounded px-3 py-2 w-full">
                    <option value="TORSO" {{ old('type', $product->type) == 'TORSO' ? 'selected' : '' }}>TORSO
                    </option>
                    <option value="LEGS" {{ old('type', $product->type) == 'LEGS' ? 'selected' : '' }}>LEGS
                    </option>
                    <option value="SHOES" {{ old('type', $product->type) == 'SHOES' ? 'selected' : '' }}>SHOES
                    </option>
                    <option value="ACCESSORIES" {{ old('type', $product->type) == 'ACCESSORIES' ? 'selected' : '' }}>
                        ACCESSORIES</option>
                </select>
            </div>

            <!-- Original Price -->
            <div>
                <label class="block mb-1 text-white">Original Price</label>
                <input type="number" name="original_price"
                    value="{{ old('original_price', $product->original_price) }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <!-- Discount Price -->
            <div>
                <label class="block mb-1 text-white">Discount Price</label>
                <input type="number" name="discount_price"
                    value="{{ old('discount_price', $product->discount_price) }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <!-- Discount End -->
            <div>
                <label class="block mb-1 text-white">Discount End Date</label>
                <input type="date" name="discount_end"
                    value="{{ old('discount_end', \Carbon\Carbon::parse($product->discount_end)->format('Y-m-d')) }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <!-- Image -->
            <div>
                <label class="block mb-1 text-white">Product Image</label>
                <input type="file" name="image" class="border rounded px-3 py-2 w-full">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="product image"
                        class="mt-2 w-48 h-48 object-cover rounded">
                @endif
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update Product</button>
        </form>
    </div>
</x-app-layout>
