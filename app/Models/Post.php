<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // FIX 1: Incluye HasFactory para que Post::factory() funcione.
    use HasFactory; 

    /**
     * The attributes that are mass assignable.
     * FIX 2: Permite la asignación masiva para Post::create() en el controlador.
     * Esto evita el error "MassAssignmentException".
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'titulo',
        'descripcion',
        'imagen', // Nombre del archivo que subiste
        'user_id',
    ];

    /**
     * Define la relación: Un Post pertenece a un User.
     */
    public function user()
    {
        // Asumiendo que tu modelo de usuario se llama "User"
        return $this->belongsTo(User::class)->select(['name', 'username']);
    }

    public function comentarios() 

    {
        return $this->hasMany(Comentario::class);

    }

    public function likes() 
    {
        return $this->hasMany(like::class);
    }

    public function checkLike(User $user)
    {
        return $this->likes->contains('user_id', $user->id);
    }
}