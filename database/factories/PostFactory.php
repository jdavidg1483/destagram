<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post; // Importar el modelo para el enlace

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente a este factory.
     *
     * @var string
     */
    protected $model = Post::class;
    
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Nota: Asegúrate de tener usuarios con IDs 1, 2 y 3 para evitar errores.
        return [
            'titulo' => $this->faker->sentence(5),
            'descripcion' => $this->faker->sentence(20),
            
            // CORRECCIÓN: Agregué un punto (.) antes de 'jpg' para un formato de archivo válido.
            // Si quieres que la imagen sea más dinámica, puedes usar: $this->faker->imageUrl()
            'imagen' => $this->faker->uuid() . '.jpg', 
            
            // Asigna un ID de usuario existente
            'user_id' => $this->faker->randomElement([1, 2, 3]),
        ];
    }
}