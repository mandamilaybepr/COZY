<x-layout>
    <div class="card">

        <a href="{{ route('dashboard') }}" class="block mb-2 text-xs">retour</a>
        <form action="{{ route('posts.update', $post) }}" method="post">
            @csrf
            @method('PUT')
            {{-- Titre --}}
            <div class="mb-4">
                <label for="title" class="block font-medium mb-1">Titre</label>
                <input type="text" name="title" id="title" value="{{ $post->title }}"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Body --}}
            <div class="mb-4">
                <label for="body" class="block font-medium mb-1">Contenu</label>
                <textarea name="body" id="body" rows="6"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('body') border-red-500 @enderror">{{ $post->body }}</textarea>
                @error('body')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition">
                modifier
            </button>
        </form>
    </div>
</x-layout>
