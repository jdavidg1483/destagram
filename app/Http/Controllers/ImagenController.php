<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager; // Usamos la clase Manager directamente
use Intervention\Image\Drivers\Gd\Driver; // Usamos el Driver GD

class ImagenController extends Controller
{
    public function store(Request $request)
    {
        // 1. Obtiene los archivos. Esto devolverá un array si el input es multiple.
        $files = $request->file('file');

        // 2. Comprobación de que es un array y tiene elementos (solución al problema de array)
        if (is_array($files) && count($files) > 0) {
            
            // Accede al primer (y presumiblemente único) archivo subido.
            $imagen = $files[0]; 
            
        } elseif ($files) {
            // Si no es un array, pero tiene contenido (archivo individual)
            $imagen = $files;
        } else {
            // Manejar error: No se encontró ningún archivo
            return response()->json(['error' => 'No se ha subido ningún archivo.'], 400);
        }

        // --- Manejo de Imagen con el Manager (Solución al error "Class not found") ---
        
        // Creamos una instancia del Manager usando el Driver GD
        $manager = new ImageManager(new Driver());

        // Procesamos la imagen usando el Manager
        $imagenServidor = $manager->read($imagen);

        // Generamos un nombre único y la extensión
        $nombreImagen = Str::uuid() . "." . $imagen->extension(); 
        
        $imagenServidor->cover(1000, 1000); // cover es más robusto que fit

        // Definimos la ruta del directorio de guardado
        $rutaDestino = public_path('uploads');

        // IMPORTANTE: Se verifica si el directorio existe. Si no existe, se crea.
        // El error indica "Directory does not exist."
        if (!is_dir($rutaDestino)) {
            // Creamos el directorio de forma recursiva (true) con permisos 0777 para asegurar la escritura en entornos Docker/dev.
            // Si no usas Docker, podrías usar 0755
            mkdir($rutaDestino, 0777, true);
        }

        // Definimos la ruta de guardado COMPLETA (directorio + nombre del archivo)
        $imagenPath = $rutaDestino . '/' . $nombreImagen;

        // Guardamos la imagen
        $imagenServidor->save($imagenPath);

        return response()->json(['imagen' => $nombreImagen ]);
    }
}