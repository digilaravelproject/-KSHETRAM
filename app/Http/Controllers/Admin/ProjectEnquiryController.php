<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectEnquiry;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectEnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        return view('admin.project-enquiries.index', [
            'search' => $search,
            'enquiries' => ProjectEnquiry::with('project.builder')
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('project', fn ($project) => $project->where('name', 'like', "%{$search}%"));
                }))
                ->latest()->paginate(10)->withQueryString(),
        ]);
    }

    public function show(ProjectEnquiry $projectEnquiry): View
    {
        $projectEnquiry->load('project.builder');
        if ($projectEnquiry->status === 'new') {
            $projectEnquiry->update(['status' => 'viewed']);
        }

        return view('admin.project-enquiries.show', ['enquiry' => $projectEnquiry]);
    }
}
