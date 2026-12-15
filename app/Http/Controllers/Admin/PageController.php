<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FrontendPageController;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function themes(): View
    {
        return view('admin.themes.index', [
            'pages' => Page::whereNotIn('kind', ['builder', 'project'])->orderByRaw("kind = 'static'")->orderBy('id')->get(),
            'homepage' => Page::where('slug', 'home')->firstOrFail(),
        ]);
    }

    public function show(Page $page): RedirectResponse
    {
        return redirect()->route('admin.themes.customize', $page);
    }

    public function edit(Page $page): View
    {
        $pages = Page::whereNotIn('kind', ['builder', 'project'])->orderByRaw("kind = 'static'")->orderBy('id')->get();

        return view('admin.pages.edit', compact('page', 'pages'));
    }

    public function document(Page $page): Response
    {
        $html = $page->content_html;
        if (! $html) {
            $html = app(FrontendPageController::class)->defaultView($page)->render();
        }

        $html = app(FrontendPageController::class)->refreshAssetVersions($html);

        return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public function update(Request $request, Page $page): JsonResponse
    {
        $validated = $request->validate(['content_html' => ['required', 'string']]);
        abort_unless(Str::contains(Str::lower($validated['content_html']), '<html'), 422, 'A complete HTML document is required.');

        $page->update([
            'content_html' => $validated['content_html'],
            'updated_by' => Auth::guard('admin')->id(),
        ]);

        return response()->json(['message' => $page->title.' was updated successfully.']);
    }

    public function upload(Request $request): JsonResponse
    {
        $validated = $request->validate(['image' => ['required', 'string', 'max:20000000']]);
        abort_unless(preg_match('/^data:image\/(png|jpe?g|webp);base64,(.+)$/s', $validated['image'], $matches), 422, 'Invalid cropped image.');
        $binary = base64_decode($matches[2], true);
        abort_unless($binary !== false && getimagesizefromstring($binary), 422, 'Invalid image data.');

        $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $directory = public_path('assets/uploads/cms');
        File::ensureDirectoryExists($directory);
        $name = now()->format('YmdHis').'-'.Str::random(10).'.'.$extension;
        File::put($directory.DIRECTORY_SEPARATOR.$name, $binary);

        return response()->json(['url' => asset('assets/uploads/cms/'.$name)]);
    }
}
