@props(['post', 'full' => false])


<div class="bg-white border rounded-lg p-4">
    <div class="flex items-center gap-3 mb-3">
        @if($post->user->avatar)
            <img src="{{ asset('storage/' . $post->user->avatar) }}" alt="Avatar" class="w-10 h-10 rounded-full object-cover border border-gray-200">
        @else
            <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold border border-orange-200">
                {{ strtoupper(substr($post->user->username, 0, 1)) }}
            </div>
        @endif
        <div>
            <a href="{{ route('posts.user', $post->user) }}" class="font-medium text-gray-900 hover:text-orange-500">{{ $post->user->username }}</a>
            <p class="text-xs text-gray-500">
                {{ $post->created_at->diffForHumans() }}
            </p>
        </div>
    </div>

    {{-- Contenu --}}
    <h2 class="font-semibold mb-2">
        {{ $post->title }}
    </h2>


    @if ($full)
        <div class="text-sm">
            <span class="text-gray-600 text-sm mb-4">
                {{ $post->body }}
            </span>
        </div>
    @else
        <div class="text-sm">
            <span class="text-gray-600 text-sm mb-4">
                {{ Str::words($post->body, 15) }}
            </span>
            <a href="{{ route('posts.show', $post) }}"> ...voir plus</a>
        </div>
    @endif

<div>
    {{$slot}}
</div>



</div>
