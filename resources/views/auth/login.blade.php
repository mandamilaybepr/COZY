<x-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">

        <form action="{{ route('login') }}" method="post"
              class="bg-white p-8 rounded-2xl shadow-sm w-full max-w-md border">
            @csrf

            <h1 class="text-2xl font-bold text-center mb-6 text-gray-800">
                Se connecter
            </h1>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">Email</label>
                <input type="text" name="email"
                       class="w-full px-4 py-2 border rounded-lg bg-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-400">
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">Mot de passe</label>
                <input type="password" name="password"
                       class="w-full px-4 py-2 border rounded-lg bg-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-400">
            </div>

            {{-- Error --}}
            @error('failed')
                <p class="text-red-500 text-sm mb-4">{{ $message }}</p>
            @enderror

            {{-- Remember --}}
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="mr-2">
                    Se souvenir de moi
                </label>
            </div>

            {{-- Button --}}
            <button
                class="w-full bg-gray-800 text-white py-2 rounded-lg font-semibold hover:bg-black transition">
                Se connecter
            </button>

        </form>
    </div>
</x-layout>