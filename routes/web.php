<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ImagenController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\FollowerController;      
use App\Http\Controllers\HomeController;      

// PÁGINA PRINCIPAL
Route::get('/', HomeController::class)->name('home');


// REGISTER
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

// LOGIN
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store']);

// LOGOUT
Route::post('/logout', [LogoutController::class, 'store'])->name('logout');

// CREAR POSTS
Route::get('/posts/create', [PostController::class, 'create'])
    ->middleware('auth')
    ->name('posts.create');

Route::post('/posts', [PostController::class, 'store'])
    ->middleware('auth')
    ->name('posts.store');

// MOSTRAR UN POST
Route::get('/{user:username}/posts/{post}', [PostController::class, 'show'])
    ->middleware('auth')
    ->name('posts.show');

// COMENTARIOS EN POST
Route::post('/{user:username}/posts/{post}', [ComentarioController::class, 'store'])
    ->middleware('auth')
    ->name('comentarios.store');

// ELIMINAR POST
Route::delete('/posts/{post}', [PostController::class, 'destroy'])
    ->middleware('auth')
    ->name('posts.destroy');

// SUBIR IMÁGENES
Route::post('/imagenes', [ImagenController::class, 'store'])
    ->middleware('auth')
    ->name('imagenes.store');

// PERFIL
Route::get('/editar-perfil', [PerfilController::class, 'index'])
    ->middleware('auth')
    ->name('perfil.index');

Route::post('/editar-perfil', [PerfilController::class, 'store'])
    ->middleware('auth')
    ->name('perfil.store');

// LIKES A LOS POSTS
Route::post('/posts/{post}/likes', [LikeController::class, 'store'])
    ->middleware('auth')
    ->name('posts.likes.store');

Route::delete('/posts/{post}/likes', [LikeController::class, 'destroy'])
    ->middleware('auth')
    ->name('posts.likes.destroy');

// SIGUIENDO A USUARIOS
Route::post('/{user:username}/follow', [FollowerController::class, 'store'])->name('users.follow');
Route::delete('/{user:username}/unfollow', [FollowerController::class, 'destroy'])->name('users.unfollow');
// PERFIL DEL USUARIO → SIEMPRE LA ÚLTIMA RUTA
Route::get('/{user:username}', [PostController::class, 'index'])
    ->middleware('auth')
    ->name('posts.index');
