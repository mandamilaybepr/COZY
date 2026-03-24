<x-layout>
    <div class="max-w-6xl mx-auto py-10">


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
         <x-postCard :post="$post"/>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>

</x-layout>
