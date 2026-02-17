<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class ReviewController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return Inertia::render('Reviews/Index', [
            'reviews' => $user->reviews()->latest('published_at')->paginate(2),
            'stats' => [
                'average' => round($user->reviews()->avg('rating'), 1) ?: 0,
                'total' => $user->reviews()->count(),
            ]
        ]);
    }
}
