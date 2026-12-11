<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallRequest;
use Illuminate\View\View;

class CallRequestController extends Controller
{
    public function index(): View
    {
        $requests = CallRequest::latest()->paginate(20);

        return view('admin.call-requests.index', compact('requests'));
    }
}
