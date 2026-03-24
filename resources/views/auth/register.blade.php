<x-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">

        <form action="{{ route('register') }}" method="post"
              class="bg-white border rounded-lg p-6 w-full max-w-md">
            @csrf

            <h1 class="text-xl font-semibold mb-6 text-gray-800 text-center">
                Inscription
            </h1>

            {{-- Username --}}
            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">
                    Nom d'utilisateur
                </label>
                <input type="text" name="username" value="{{ old('username') }}"
                       class="w-full px-3 py-2 border rounded-md bg-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-400 @error('username') border-red-500 @enderror">
                @error('username')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">
                    Email
                </label>
                <input type="text" name="email" value="{{ old('email') }}"
                       class="w-full px-3 py-2 border rounded-md bg-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-400 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">
                    Mot de passe
                </label>
                <input type="password" name="password"
                       class="w-full px-3 py-2 border rounded-md bg-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-400 @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="mb-6">
                <label class="block text-sm text-gray-600 mb-1">
                    Confirmer votre mot de passe
                </label>
                <input type="password" name="password_confirmation"
                       class="w-full px-3 py-2 border rounded-md bg-gray-50 focus:outline-none focus:ring-1 focus:ring-gray-400">
            </div>

            {{-- Button --}}
            <button
                class="w-full bg-gray-800 text-white py-2 rounded-md hover:bg-black transition">
                S'inscrire
            </button>

        </form>
    </div>
</x-layout>