<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\View;

class InviteController extends Controller
{
    /**
     * Display a specific wedding invitation card.
     */
    public function show(string $slug)
    {
        $slug = strtolower(trim($slug, '/'));

        $viewName = 'invites.' . $slug;
        if (!View::exists($viewName)) {
            $viewName = 'invites.' . $slug . '.index';
        }

        if (!View::exists($viewName)) {
            abort(404);
        }

        return response()
            ->view($viewName)
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }
}
