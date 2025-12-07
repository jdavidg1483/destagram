@extends('layouts.app')

@section('titulo')
  Inicia Sesión en JoinovaGroup!
@endsection

@section('contenido')
   <div class="md:flex md:justify-center md:gap-10 md:items-center">
       
       <div class="md:w-6/12 p-5">
           <img src="{{ asset('img/login.jpg') }}" alt="Imagen Login Usuario">
       </div>

       <div class="md:w-4/12 bg-white p-6 rounded-lg shadow-xl">

           <form method="POST" action="{{ route('login') }}" novalidate>
               @csrf

               @if(session('mensaje'))
                   <p class="bg-red-500 text-white text-sm p-2 rounded-lg mt-2">
                       {{ session('mensaje') }}
                   </p>
               @endif

               {{-- Email --}}
               <div class="mb-5">
                   <label for="email" class="mb-2 block text-gray-500 font-bold">Email</label>
                   <input 
                       id="email"
                       name="email"
                       type="email"
                       placeholder="Tu Email"
                       class="border p-3 w-full rounded-lg @error('email') border-red-500 @enderror"
                       value="{{ old('email') }}"
                   >
                   @error('email')
                       <p class="bg-red-500 text-white text-sm p-2 rounded-lg mt-2">
                           {{ $message }}
                       </p>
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
                       class="border p-3 w-full rounded-lg @error('password') border-red-500 @enderror"
                   >
                   @error('password')
                       <p class="bg-red-500 text-white text-sm p-2 rounded-lg mt-2">
                           {{ $message }}
                       </p>
                   @enderror

                   <div class="mb-5">
                      <input type="checkbox" name="remember"><label class="text-gray-500 text-sm" for="">Matener sesion abierta</label>
                   </div>
               </div>

               {{-- Botón --}}
               <input 
                   type="submit"
                   value="Iniciar Sesión"
                   class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer font-bold w-full p-3 text-white rounded-lg"
               />

           </form>
       </div>
   </div>
@endsection
