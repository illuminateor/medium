<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PublicProfileController extends Controller
{
    public function show(User $user)
    {
        $posts = $user->posts()
            ->with(['user', 'media'])
            ->where(function (Builder $query) {
                $query->where('published_at', '<=', now())
                    ->orWhere('published_at', '=', null);
            })
            ->withCount('claps')
            ->latest()
            ->paginate();

        return view('profile.show', [
            'user' => $user,
            'posts' => $posts,
        ]);
    }
}