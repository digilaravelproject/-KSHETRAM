<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallRequest;
use App\Models\Page;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'pageCount' => Page::count(),
            'publishedPages' => Page::whereNotNull('content_html')->count(),
            'staticPages' => Page::where('kind', 'static')->count(),
            'totalRequests' => CallRequest::count(),
            'newRequests' => CallRequest::where('status', 'new')->count(),
            'monthRequests' => CallRequest::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            'recentRequests' => CallRequest::latest()->limit(5)->get(),
            'managedPages' => Page::orderByRaw("kind = 'static'")->orderBy('id')->get(),
        ]);
    }
}
