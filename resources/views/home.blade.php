<x-guest-layout>

    {{-- Guest CTA --}}
    @guest
    <div class="w-full flex flex-col md:flex-row items-center justify-between gap-4 px-6 py-6">
        <div>
            <h2 class="text-xl font-semibold text-white">Are you a shop owner?</h2>
            <p class="text-white text-sm mt-1">
                Login or register to add and manage your discounted products.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('login') }}"
               class="px-5 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="px-5 py-2 rounded-lg bg-green-600 text-white font-medium hover:bg-green-700 transition">
                Register
            </a>
        </div>
        {{-- <div class="bg-gradient-to-r from-blue-50 to-green-50 border rounded-2xl p-6 shadow flex flex-col md:flex-row items-center justify-between gap-4">
        </div> --}}
    </div>
    @endguest


{{-- new banner function --}}

<div class="relative w-full h-96 overflow-hidden rounded-xl shadow-lg">
    @foreach($bannerProducts as $key => $product)
        <div
            class="absolute inset-0 transition-opacity duration-700 ease-in-out {{ $key === 0 ? 'opacity-100' : 'opacity-0' }}"
            data-slide="{{ $key }}"
            style="background-image: url('{{ asset('storage/' . $product->image) }}'); background-size: cover; background-position: center;"
        >
            <div class="bg-black/40 w-full h-full flex flex-col justify-center items-start p-10">
                <h2 class="text-3xl font-bold text-white">{{ $product->brand }} {{ $product->model }}</h2>
                <p class="text-white mt-2">
                    Shop: {{ $product->user->name }} | Discount ends: {{ \Carbon\Carbon::parse($product->discount_end)->format('d M Y') }}
                </p>
            </div>
        </div>
    @endforeach

    <!-- Prev/Next buttons -->
    <button id="prevSlide" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/50 text-white px-3 py-2 rounded-lg hover:bg-black/70">⟨</button>
    <button id="nextSlide" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/50 text-white px-3 py-2 rounded-lg hover:bg-black/70">⟩</button>

    <!-- Dots -->
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
        @foreach($bannerProducts as $key => $product)
            <button class="w-3 h-3 rounded-full bg-white/50" data-dot="{{ $key }}"></button>
        @endforeach
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    let current = 0;
    const slides = document.querySelectorAll('[data-slide]');
    const dots = document.querySelectorAll('[data-dot]');

    function showSlide(index) {
        slides.forEach((s, i) => s.classList.toggle('opacity-100', i === index));
        slides.forEach((s, i) => s.classList.toggle('opacity-0', i !== index));

        dots.forEach((d, i) => d.classList.toggle('bg-white', i === index));
        dots.forEach((d, i) => d.classList.toggle('bg-white/50', i !== index));

        current = index;
    }

    document.getElementById('prevSlide').addEventListener('click', () => {
        let nextIndex = (current - 1 + slides.length) % slides.length;
        showSlide(nextIndex);
    });

    document.getElementById('nextSlide').addEventListener('click', () => {
        let nextIndex = (current + 1) % slides.length;
        showSlide(nextIndex);
    });

    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            showSlide(parseInt(dot.dataset.dot));
        });
    });

    // Optional: auto-slide every 5 seconds
    setInterval(() => {
        let nextIndex = (current + 1) % slides.length;
        showSlide(nextIndex);
    }, 5000);
});
</script>


{{-- new banner function ends --}}



    {{-- Filters --}}
    <div class="w-full xl:max-w-full my-6 px-6">
        <form method="GET" action="{{ route('products.index') }}">

            {{-- Gender --}}
            <select name="gender" class="border rounded-lg px-5 py-2">
                <option value="">All Genders</option>
                <option value="MAN" {{ request('gender') == 'MAN' ? 'selected' : '' }}>MAN</option>
                <option value="WOMAN" {{ request('gender') == 'WOMAN' ? 'selected' : '' }}>WOMAN</option>
                <option value="KIDS" {{ request('gender') == 'KIDS' ? 'selected' : '' }}>KIDS</option>
            </select>

            {{-- Type --}}
            <select name="type" class="border rounded-lg px-3 py-2">
                <option value="">ALL</option>
                <option value="TORSO" {{ request('type') == 'TORSO' ? 'selected' : '' }}>TORSO</option>
                <option value="LEGS" {{ request('type') == 'LEGS' ? 'selected' : '' }}>LEGS</option>
                <option value="SHOES" {{ request('type') == 'SHOES' ? 'selected' : '' }}>SHOES</option>
                <option value="ACCESSORIES" {{ request('type') == 'ACCESSORIES' ? 'selected' : '' }}>
                    ACCESSORIES
                </option>
            </select>

            <button type="submit"
                    class="bg-orange-600 text-white px-5 py-2 rounded-lg hover:bg-orange-700 transition">
                Filter
            </button>
        </form>
    </div>


    {{-- Products --}}
    <div class="max-w-full xl:max-w-[1600px] mx-auto px-6
            grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 ">
        @forelse($products as $product)
            <div class="bg-[#252530] rounded-2xl shadow hover:shadow-lg transition overflow-hidden">

                {{-- Image --}}
                @if($product->image)
                    <div class="h-56 overflow-hidden">
                        <img src="{{ asset('storage/' . $product->image) }}"
                             class="w-full h-full object-cover hover:scale-105 transition duration-300">
                    </div>
                @endif

                {{-- Content --}}
                <div class="p-5">
                    <h3 class="font-semibold text-lg text-white">
                        {{ $product->brand }} {{ $product->model }}
                    </h3>

                    <p class="text-sm text-white mt-1">
                        Shop: {{ $product->user->name }}
                    </p>

                    <div class="mt-3">
                        <span class="line-through text-gray-400 text-sm">
                            ${{ $product->original_price }}
                        </span>
                        <span class="text-red-600 font-bold text-lg ml-2">
                            ${{ $product->discount_price }}
                        </span>
                    </div>

                    <p class="text-xs text-gray-500 mt-2">
                        Discount ends:
                        {{ \Carbon\Carbon::parse($product->discount_end)->format('d M Y') }}
                    </p>

                    {{-- Owner actions --}}
                    @auth
                        @if(auth()->id() === $product->user_id)
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('products.edit', $product) }}"
                               class="flex-1 bg-green-600 text-white text-center py-2 rounded-lg hover:bg-green-700 transition">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-gray-500">
                No discounted products at the moment.
            </p>
        @endforelse
    </div>

</x-guest-layout>
