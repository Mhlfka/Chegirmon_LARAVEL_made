<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Product
        </h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div style="color:red;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-4">
                <label class="text-white">Brand</label>
                <input type="text" name="brand" class="w-full border p-2" required>
            </div>

            <div class="mb-4">
                <label class="text-white">Model</label>
                <input type="text" name="model" class="w-full border p-2" required>
            </div>

            <div class="mb-4">
                <label class="text-white">Gender</label>
                <select name="gender" class="w-full border p-2">
                    <option value="MAN">MAN</option>
                    <option value="WOMAN">WOMAN</option>
                    <option value="KIDS">KIDS</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="text-white">Type</label>
                <select name="type" class="w-full border p-2">
                    <option value="TORSO">TORSO</option>
                    <option value="LEGS">LEGS</option>
                    <option value="SHOES">SHOES</option>
                    <option value="ACCESSORIES">ACCESSORIES</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="text-white">Original Price</label>
                <input type="number" step="0.01" name="original_price" class="w-full border p-2">
            </div>

            <div class="mb-4">
                <label class="text-white">Discount Price</label>
                <input type="number" step="0.01" name="discount_price" class="w-full border p-2">
            </div>

            <div class="mb-4">
                <label class="text-white">Discount Ends</label>
                <input type="date" name="discount_end" class="w-full border p-2">
            </div>

            <div class="mb-4">
                <label>Product Image</label>
                <input type="file" name="image" class="w-full border p-2 text-white">
            </div>

            <button class="bg-blue-600 text-white px-4 py-2">
                Save Product
            </button>
        </form>
    </div>
</x-app-layout>
