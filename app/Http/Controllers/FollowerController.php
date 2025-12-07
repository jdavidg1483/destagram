<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FollowerController extends Controller
{
    public function store(User $user)
    {
        // Evitar duplicate follow
        if (! $user->followers()->where('follower_id', auth()->id())->exists()) {
            $user->followers()->attach(auth()->id());
        }

        return back();
    }

    public function destroy(User $user)
    {
        $user->followers()->detach(auth()->id());

        return back();
    }
}
