@extends('layouts.app')

@section('titulo')
    {{ $post->titulo }}
@endsection

@section('contenido')

<div class="container mx-auto md:flex">
  <div class="md:w-1/2">
        <img src="{{ asset('uploads/' . $post->imagen) }}" alt="{{ $post->titulo }}">

        <div class="p-3 flex items-center gap-4">

       <div class="my-4">
        @auth

        <livewire:like-post :post="$post" />
            
         
        </div>
           @endauth
           
        </div>

        <div>
            <p class="font-bold">{{ $post->user->username }}</p>
            <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
            <p class="mt-5">{{ $post->descripcion }}</p>
        </div>
       @auth
           
     @if ($post->user_id === auth()->user()->id)
         
     
        <form method="POST" action="{{ route('posts.destroy', $post) }}">
            @method('DELETE')
            @csrf
          <input 
             type="submit"
             value="Emilinar Post"
             class="bg-red-500 hover:bg-red-600 p-2 rounded text-white font-bold mt-4 cursor-pointer"
          
          />
        </form>
          @endauth
        @endif
    </div>


  

<div class="md:w-1/2 p-5">
       <div class="shadow bg-white p-5 mb-5">
           @auth
            <p class="text-xl font-bold text-center mb-4">+Nuevo Comentario</p>
            @if(session('mensaje'))    
               <div class="bg-green-500 p-2 rounded-lg mb-6 text-white text-center font-bold">
                {{ session('mensaje') }}
               </div>
            @endif
            
            <form action="{{ route('comentarios.store', ['post' => $post, 'user' => $user]) }}" method="POST">
                @csrf
                <label for="comentario" class="mb-2 block text-gray-500 font-bold">Comenta</label>
                  <textarea
    id="comentario"
    name="comentario"
    placeholder="Descripcion de la Publicacion"
    class="border p-3 w-full rounded-lg @error('comentario') border-red-500 @enderror"
>{{ old('comentario') }}</textarea>

                   @error('comentario')
                       <p class="bg-red-500 text-white text-sm p-2 rounded-lg mt-2">{{ $message }}</p>
                   @enderror

                    {{-- Botón --}}
               <input 
                   type="submit"
                   value="Comentar"
                   class="bg-sky-600 hover:bg-sky-700 mt-3 transition-colors cursor-pointer font-bold w-full p-3 text-white rounded-lg"
               />
            </form>
             @endauth

             <div class="bg-white shadow mb-5 max-h-96 overflow-y-scroll mt-10">
                  @if ($post->comentarios->count())
                      @foreach ($post->comentarios as $comentario )
                          <div class="p-5 border-gray-300 border-b">
                            <a class="font-bold" href="{{ route('posts.index', $comentario->user) }}">{{ $comentario->user->username }}</a>
                                 <p>{{ $comentario->comentario }}</p>
                                 <p class="text-sm text-gray-500">{{ $comentario->created_at->diffForHumans() }}</p>
                          </div>
                      @endforeach
                  @else
                      <p class="p-10 text-center">Sin Comentarios</p>
                      
                  @endif
             </div>
       </div>
   </div>
</div>

@endsection