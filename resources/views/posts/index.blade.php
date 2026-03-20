<x-layout>
    <div class="max-w-6xl mx-auto py-10">

        <h1 class="text-2xl font-bold mb-8 text-gray-800">
            Dernières publications
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <div class="bg-white border rounded-lg p-4">

                    {{-- Header simplifié --}}
                    <div class="mb-2">
                        <p class="text-xs text-gray-500">
                            {{ $post->created_at->diffForHumans() }}
                        </p>
                    </div>

                    {{-- Contenu --}}
                    <h2 class="font-semibold mb-2">
                        {{ $post->title }}
                    </h2>

                    <p class="text-gray-600 text-sm mb-4">
                        {{ Str::words($post->body, 15, ' ...voir plus') }}
                    </p>

                    {{-- Actions --}}
                    <div class="flex items-center gap-4 text-gray-700">
                        <button class="hover:text-red-500 transition"></button>
                        <button class="hover:text-blue-500 transition"></button>
                        <button class="hover:text-green-500 transition"></button>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>

</x-layout>
