<x-layout>
    <p class="px-4 py-2 font-semibold text-gray-700">
        Bienvenue {{ Auth::user()->username }}
    </p>

    <div class="bg-white shadow-md rounded-xl p-6 mb-6 max-w-xl mx-auto">
        <h2 class="font-bold text-xl mb-4">Créer une publication</h2>


        {{-- session message --}}
        @if (session('success'))
            <div class="mb-2">
                <x-flashMsg msg="{{ session('success') }}" />

                <p>{{ session('success') }}</p>
            </div>
        @endif


        <form action="{{ route('posts.store') }}" method="post">
            @csrf

            {{-- Titre --}}
            <div class="mb-4">
                <label for="title" class="block font-medium mb-1">Titre</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Body --}}
            <div class="mb-4">
                <label for="body" class="block font-medium mb-1">Contenu</label>
                <textarea name="body" id="body" rows="6"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('body') border-red-500 @enderror">{{ old('body') }}</textarea>
                @error('body')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition">
                Créer
            </button>
        </form>
    </div>
</x-layout>
