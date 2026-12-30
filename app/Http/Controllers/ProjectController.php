<?php

namespace App\Http\Controllers;

use App\Mail\ProjectEnquiryReceived;
use App\Models\Project;
use App\Models\ProjectEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function show(Project $project): Response|View
    {
        abort_unless($project->active && $project->builder?->active, 404);
        $project->load(['builder', 'page']);

        $html = view('frontend.projects.show', compact('project'))->render();

        return response(app(\App\Support\SiteSections::class)->render($html, false));
    }

    public function enquire(Request $request, Project $project): RedirectResponse
    {
        abort_unless($project->active, 404);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'preferred_configuration' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $enquiry = $project->enquiries()->create($validated + ['ip_address' => $request->ip()]);
        Mail::to(config('project-enquiries.recipient'))->send(new ProjectEnquiryReceived($enquiry));

        return back()->with('project_enquiry_sent', true)->withFragment('project-enquiry');
    }
}
