<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Contact Us
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <h3 class="text-white text-2xl font-bold mb-4">Get in Touch</h3>
        <p class="text-white mb-4">
            If you have questions or need support, please feel free to reach out to us.
        </p>

        <form class="space-y-4 text-white" action="#" method="POST">
            @csrf
            <div>
                <label class="block">Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2 text-black" required>
            </div>
            <div>
                <label class="block">Email</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2 text-black" required>
            </div>
            <div>
                <label class="block">Message</label>
                <textarea name="message" rows="5" class="w-full border rounded px-3 py-2 text-black" required></textarea>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Send Message
            </button>
        </form>
            {{-- <div class="bg-white shadow rounded-lg p-6">
            </div> --}}
    </div>
</x-app-layout>
