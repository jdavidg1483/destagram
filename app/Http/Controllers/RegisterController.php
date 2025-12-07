<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Mostrar formulario
    public function index()
    {
        return view('auth.register');
    }

    // Guardar usuario
    public function store(Request $request)
    {
        // Modificar el request
        $request->request->add(['username' => Str::slug($request->username)]);

        // Validación
        $request->validate([
            'name' => 'required|max:60',
            'username' => 'required|unique:users|min:3|max:20',
            'email' => 'required|email|unique:users|max:60',
            'password' => 'required|min:6'
        ]);

        // Crear usuario
        User::create([
            'name' => $request->name,
            'username' => Str::lower($request->username),
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Autenticar al usuario recién registrado
        auth()->attempt($request->only('email', 'password'));

        // Redirigir al muro
        return redirect()->route('posts.index');
    }
}
