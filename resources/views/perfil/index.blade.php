@extends('layouts.app')

@section('titulo')
    Editar Perfil: {{ auth()->user()->username }}
@endsection

@section('contenido')
    <div class="md: flex md:justify-center">
        <div class="md:w-1/2 bg-white shadow p-6">
           <form class="mt-10 md:mt-0" method="POST" enctype="multipart/form-data" action="{{ route('perfil.store') }}">
            @csrf
                 {{-- Nombre --}}
               <div class="mb-5">
                   <label for="username" class="mb-2 block text-gray-500 font-bold">Username</label>
                   <input 
                       id="username"
                       name="username"
                       type="text"
                       placeholder="Tu Nombre de Ususario"
                       class="border p-3 w-full rounded-lg @error('username') border-red-500 @enderror"
                       value="{{ auth()->user()->username }}"
                   >
                   @error('username')
                       <p class="bg-red-500 text-white text-sm p-2 rounded-lg mt-2">{{ $message }}</p>
                   @enderror
               </div>

                   {{-- Imagen del Perfil --}}
               <div class="mb-5">
                   <label for="imagen" class="mb-2 block text-gray-500 font-bold">Imagen de Perfil</label>
                   <input 
                       id="imagen"
                       type="file"
                        name="imagen"  
                       class="border p-3 w-full rounded-lg"
                       value=""
                       accept=".jpg, .jpeg, .png"
                   >
                    {{-- Botón --}}
               <input 
                   type="submit"
                   value="Guardar Cambios"
                   class="mt-3 bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer font-bold w-full p-3 text-white rounded-lg"
               />
               </div>
           </form>
        </div>
    </div>
@endsection