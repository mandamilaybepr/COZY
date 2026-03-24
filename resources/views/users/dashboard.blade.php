<x-layout>
    <p class="px-4 py-2 font-semibold text-gray-700"> Bienvenue {{ Auth::user()->username }} </p>

    {{-- Section Profil (Ajouter / Modifier) --}}
    <div class="bg-white shadow-md rounded-xl p-6 mb-6 max-w-xl mx-auto">
        <h2 class="font-bold text-xl mb-4">Mon Profil</h2>
        
        <form action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="username" class="block font-medium mb-1">Nom d'utilisateur</label>
                <input type="text" name="username" id="username" value="{{ old('username', Auth::user()->username) }}"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('username') border-red-500 @enderror">
                @error('username')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="block font-medium mb-1">Adresse Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}"
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="bio" class="block font-medium mb-1">Bio (Ajouter des détails)</label>
                <textarea name="bio" id="bio" rows="3" placeholder="Écrivez quelque chose sur vous..."
                          class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('bio') border-red-500 @enderror">{{ old('bio') }}</textarea>
                @error('bio')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="avatar" class="block font-medium mb-1">Photo de profil</label>
                @if(Auth::user()->avatar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar" class="w-16 h-16 rounded-full object-cover">
                    </div>
                @endif
                <input type="file" name="avatar" id="avatar" class="w-full">
                @error('avatar')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end mt-4">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 transition">Ajouter / Mettre à jour mon profil</button>
            </div>
        </form>
    </div>

    <div class="bg-white shadow-md rounded-xl p-6 mb-6 max-w-xl mx-auto">
        <h2 class="font-bold text-xl mb-4">Créer une publication</h2> {{-- session message --}} @if (session('success'))
            <div class="mb-2"> <x-flashMsg msg="{{ session('success') }}" />
                <p>{{ session('success') }}</p>
            </div>
        @elseif (session('delete'))
            <x-flashMsg msg="{{ session('delete') }} " bg="bg-red-500" />
        @endif
        <form action="{{ route('posts.store') }}" method="post" enctype="multipart/form-data"> @csrf {{-- Titre --}}
            <div class="mb-4"> <label for="title" class="block font-medium mb-1">Titre</label> <input
                    type="text" name="title" id="title" value="{{ old('title') }}"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            {{-- Body --}}
            <div class="mb-4"> <label for="body" class="block font-medium mb-1">Contenu</label>
                <textarea name="body" id="body" rows="6"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('body') border-red-500 @enderror">{{ old('body') }}</textarea> @error('body')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror

                {{-- image --}}
                <div class="mb-4">
                    <label for="image">Image:</label>
                    <input type="file" name="image" id="image">
                    @error('image')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
            </div> <button type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition"> Créer </button>
        </form>
    </div>
    <h2> mes publications </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
        @foreach ($posts as $post)
            <div class="relative">

                <x-postCard :post="$post">

                    <div x-data="{ open: false }" class="absolute top-2 right-2">

                        {{-- bouton ⋮ --}}
                        <button @click="open = !open" class="text-gray-500 hover:text-black text-xl">
                            ⋮
                        </button>

                        {{-- menu --}}
                        <div x-show="open" @click.outside="open = false" x-transition
                            class="mt-2 w-32 bg-white border rounded-lg shadow-md">

                            {{-- modifier --}}
                            <a href="{{ route('posts.edit', $post) }}"
                                class="block px-4 py-2 hover:bg-gray-100 text-sm">
                                Modifier
                            </a>

                            {{-- supprimer --}}
                            <form action="{{ route('posts.destroy', $post) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 hover:bg-red-100 text-red-500 text-sm">
                                    Supprimer
                                </button>
                            </form>

                        </div>

                    </div>

                </x-postCard>
            </div>
        @endforeach
    </div>
    <div class="mt-8"> {{ $posts->links() }} </div>
</x-layout>
