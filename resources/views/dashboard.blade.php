@extends('layouts.app')

@section('titulo')
  Perfil: {{ $user->username }}
@endsection

@section('contenido')
<div class="flex justify-center">
    <div class="w-full md:w-8/12 lg:w-6/12 flex flex-col items-center md:flex-row">

        {{-- COLUMNA 1 -> IMAGEN --}}
        <div class="w-full md:w-4/12 flex justify-center md:justify-start px-5">
    <img 
        src="{{ $user->imagen ? asset('perfiles') .'/' . $user->imagen : asset('img/usuario.svg') }}" 
        alt="usuario"
        class="rounded-full w-40 h-40 object-cover"
    />
</div>

        {{-- COLUMNA 2 -> INFO --}}
        <div class="w-8/12 md:w-8/12 px-5 flex flex-col items-center md:items-start py-10">

          <div class="flex items-center gap-2">
              <p class="text-red-700 text-2xl font-bold">{{ $user->username }}</p>

            @auth
                @if ($user->id === auth()->user()->id)
                    <a class="text-gray-500 hover:text-gray-600 cursor-pointer" href="{{ route('perfil.index') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                        </svg>

                    </a>
                @endif
            @endauth
          </div>

            <p class="text-gray-800 text-sm mb-3 font-bold mt-5">
                {{$user->followers->count()}} 
                <span class="font-normal">@choice('Seguidor|Seguidores', $user->followers->count())</span>
            </p>

            <p class="text-gray-800 text-sm mb-3 font-bold">
                {{$user->followings->count()}} 
                <span class="font-normal">Siguiendo</span>
            </p>

            <p class="text-gray-800 text-sm mb-3 font-bold">

                 {{ $user->posts->count() }}
                 <span class="font-normal">Posts</span>
            </p>
@auth
    {{-- Si NO lo sigo --}}
    @if (!auth()->user()->followings()->where('user_id', $user->id)->exists())
        <form action="{{ route('users.follow', $user->username) }}" method="POST">
            @csrf
            <input 
                type="submit" 
                class="bg-blue-600 text-white rounded-lg px-4 py-1.5 text-sm font-semibold 
                       cursor-pointer transition-colors duration-200 
                       hover:bg-blue-700 active:bg-blue-800"
                value="Seguir"
            >
        </form>
    @else
        {{-- Si YA lo sigo --}}
        <form action="{{ route('users.unfollow', $user->username) }}" method="POST">
            @csrf
            @method('DELETE')
            <input 
                type="submit" 
                class="bg-red-600 text-white rounded-lg px-4 py-1.5 text-sm font-semibold 
                       cursor-pointer transition-colors duration-200 
                       hover:bg-red-700 active:bg-red-800"
                value="Dejar de seguir"
            >
        </form>
    @endif
@endauth



        </div>

    </div>
</div>

<section class="container mx-auto mt-10">
    <h2 class="text-4xl text-center font-black my-10">Publicaciones</h2>

    <x-listar-post :posts="$posts" />
</section>


@endsection
