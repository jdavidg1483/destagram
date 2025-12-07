@extends('layouts.app')

@section('titulo')
   Registrate en JoinovaGroup!
@endsection

@section('contenido')
   <div class="md:flex md:justify-cente md:gap-10 md:items-center">
       <div class="md:w-6/12 p-5">
        <img src="{{ asset('img/registrar.jpg') }}" alt="Imagen Registro Usuario">
       </div>

       <div class="md:w-4/12 bg-white p-6 rounded-lg shadow-xl">

           <form action="{{ route('register') }}" method="POST" novalidate>
               @csrf

               {{-- Nombre --}}
               <div class="mb-5">
                   <label for="name" class="mb-2 block text-gray-500 font-bold">Nombre</label>
                   <input 
                       id="name"
                       name="name"
                       type="text"
                       placeholder="Tu Nombre"
                       class="border p-3 w-full rounded-lg @error('name') border-red-500 @enderror"
                       value="{{ old('name') }}"
                   >
                   @error('name')
                       <p class="bg-red-500 text-white text-sm p-2 rounded-lg mt-2">{{ $message }}</p>
                   @enderror
               </div>

               {{-- Username --}}
               <div class="mb-5">
                   <label for="username" class="mb-2 block text-gray-500 font-bold">Username</label>
                   <input 
                       id="username"
                       name="username"
                       type="text"
                       placeholder="Tu Username"
                       class="border p-3 w-full rounded-lg  @error('name') border-red-500 @enderror"
                       value="{{ old('username') }}"
                   >
                   @error('username')
                       <p class="bg-red-500 text-white text-sm p-2 rounded-lg mt-2">{{ $message }}</p>
                   @enderror
               </div>

               {{-- Email --}}
               <div class="mb-5">
                   <label for="email" class="mb-2 block text-gray-500 font-bold">Email</label>
                   <input 
                       id="email"
                       name="email"
                       type="email"
                       placeholder="Tu Email"
                       class="border p-3 w-full rounded-lg  @error('name') border-red-500 @enderror"
                       value="{{ old('email') }}"
                   >
                   @error('email')
                       <p class="bg-red-500 text-white text-sm p-2 rounded-lg mt-2">{{ $message }}</p>
                   @enderror
               </div>

               {{-- Password --}}
               <div class="mb-5">
                   <label for="password" class="mb-2 block text-gray-500 font-bold">Password</label>
                   <input 
                       id="password"
                       name="password"
                       type="password"
                       placeholder="Password"
                       class="border p-3 w-full rounded-lg  @error('name') border-red-500 @enderror"
                   >
                   @error('password')
                       <p class="bg-red-500 text-white text-sm p-2 rounded-lg mt-2">{{ $message }}</p>
                   @enderror
               </div>

               {{-- Confirmar Password --}}
               <div class="mb-5">
                   <label for="password_confirmation" class="mb-2 block text-gray-500 font-bold">Confirma tu Password</label>
                   <input 
                       id="password_confirmation"
                       name="password_confirmation"
                       type="password"
                       placeholder="Repite Password"
                       class="border p-3 w-full rounded-lg  @error('name') border-red-500 @enderror"
                   >
               </div>

               {{-- Botón --}}
               <input 
                   type="submit"
                   value="Crear Cuenta"
                   class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer font-bold w-full p-3 text-white rounded-lg"
               />

           </form>
       </div>
   </div>
@endsection
