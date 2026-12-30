<?php

namespace App\Http\Controllers;

use App\Models\Builder;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BuilderController extends Controller
{
    public function show(Builder $builder): Response|View
    {
        abort_unless($builder->active, 404);
        $builder->load(['projects' => fn ($query) => $query->where('active', true), 'page']);

        $html = view('frontend.builders.show', compact('builder'))->render();

        return response(app(\App\Support\SiteSections::class)->render($html, false));
    }
}
