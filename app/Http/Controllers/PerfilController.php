<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PerfilController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('perfil.index');
    }

    public function store(Request $request)
    {
        // Normalizar username a slug
        $request->merge([
            'username' => Str::slug($request->username)
        ]);

        // Validación
        $request->validate([
            'username' => [
                'required',
                'min:3',
                'max:20',
                'unique:users,username,' . auth()->id()
            ]
        ]);

        // --------------------------
        // PROCESAR IMAGEN (SI EXISTE)
        // --------------------------
        $nombreImagen = auth()->user()->imagen; // Mantener la actual si no se sube nueva

        if ($request->hasFile('imagen')) {

            $imagen = $request->file('imagen');

            // Cargar Intervention
            $manager = new ImageManager(new Driver());

            // Leer la imagen
            $imagenServidor = $manager->read($imagen);

            // Nombre aleatorio
            $nombreImagen = Str::uuid() . '.' . $imagen->getClientOriginalExtension();

            // Redimensionar
            $imagenServidor->cover(1000, 1000);

            // Crear carpeta si no existe
            $rutaDestino = public_path('perfiles');
            if (!is_dir($rutaDestino)) {
                mkdir($rutaDestino, 0755, true);
            }

            // Guardar imagen
            $imagenServidor->save($rutaDestino . '/' . $nombreImagen);
        }

        // --------------------------
        // GUARDAR USUARIO
        // --------------------------
        $usuario = User::find(auth()->id());
        $usuario->username = $request->username;
        $usuario->imagen = $nombreImagen ?? auth()->user()->imagen ?? null;
        $usuario->save();

        // Redirigir
        return redirect()->route('posts.index', $usuario->username);
    }
}
