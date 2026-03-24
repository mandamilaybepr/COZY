<x-layout>
    <div class="bg-white shadow-sm rounded-xl p-6 mb-8 text-center max-w-2xl mx-auto border border-gray-100">
        @if($user->avatar)
            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar de {{ $user->username }}" class="w-24 h-24 sm:w-32 sm:h-32 rounded-full mx-auto object-cover border-4 border-orange-100 mb-4 shadow-sm">
        @else
            <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full mx-auto bg-orange-100 flex items-center justify-center text-orange-500 font-bold text-3xl sm:text-5xl border-4 border-orange-200 mb-4 shadow-sm">
                {{ strtoupper(substr($user->username, 0, 1)) }}
            </div>
        @endif
        <h1 class="text-2xl font-bold text-gray-800">{{ $user->username }}</h1>
        <p class="text-gray-500 mt-1">{{ $posts->total() }} publication(s)</p>
        
        @if($user->bio)
            <div class="mt-4 px-4 py-3 bg-gray-50 rounded-lg inline-block text-left text-gray-700 italic border border-gray-100">
                {{ $user->bio }}
            </div>
        @endif
    </div>

    {{-- les pubs de l'user --}}

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($posts as $post)
            <x-postCard :post="$post" />
        @endforeach
    </div>

    <div class="mt-8">
        {{ $posts->links() }}
    </div>

</x-layout>
