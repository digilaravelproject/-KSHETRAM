<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Builder;
use App\Models\Page;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $partnerSearch = trim((string) $request->query('partner_search'));
        $projectSearch = trim((string) $request->query('project_search'));
        return view('admin.catalog.index', [
            'partnerSearch' => $partnerSearch,
            'projectSearch' => $projectSearch,
            'partners' => Builder::withCount(['projects' => fn ($query) => $query->where('active', true)])
                ->when($partnerSearch !== '', fn ($query) => $query->where('name', 'like', "%{$partnerSearch}%"))
                ->orderBy('name')->paginate(10, ['*'], 'partners_page')->withQueryString(),
            'projects' => Project::with('builder')
                ->when($projectSearch !== '', fn ($query) => $query->where(function ($query) use ($projectSearch) {
                    $query->where('name', 'like', "%{$projectSearch}%")
                        ->orWhere('location', 'like', "%{$projectSearch}%")
                        ->orWhere('status', 'like', "%{$projectSearch}%")
                        ->orWhereHas('builder', fn ($partner) => $partner->where('name', 'like', "%{$projectSearch}%"));
                }))
                ->orderBy('builder_id')->orderBy('sort_order')->paginate(10, ['*'], 'projects_page')->withQueryString(),
        ]);
    }

    public function editBuilder(Builder $builder): View
    {
        $builder->loadCount('projects');
        return view('admin.catalog.builder-edit', compact('builder'));
    }

    public function createBuilder(): View
    {
        return view('admin.catalog.builder-edit', [
            'builder' => new Builder([
                'active' => true,
                'years_experience' => '18+ Yrs',
                'sqft_delivered' => '0',
                'happy_families' => '0',
            ]),
        ]);
    }

    public function storeBuilder(Request $request): RedirectResponse
    {
        $data = $this->validateBuilder($request, true);
        $data['slug'] = $this->uniqueBuilderSlug($data['name']);
        $data['active'] = true;
        $data['logo_path'] = $this->storeImage($request->file('logo'), 'partner');
        $builder = Builder::create($data);
        $page = Page::create([
            'slug' => 'builder-'.$builder->slug,
            'title' => 'Partner · '.$builder->name,
            'uri' => 'builders/'.$builder->slug,
            'kind' => 'builder',
        ]);
        $builder->update(['page_id' => $page->id]);

        return redirect()->route('admin.catalog.builders.edit', $builder)
            ->with('status', 'Partner created successfully. You can now add projects for this partner.');
    }

    public function updateBuilder(Request $request, Builder $builder): RedirectResponse
    {
        $validated = $this->validateBuilder($request);

        $data = collect($validated)->except('logo')->all();
        $data['active'] = $builder->active;
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $this->storeImage($request->file('logo'), 'partner');
        }
        $builder->update($data);
        $builder->page?->update(['title' => 'Partner · '.$builder->name, 'content_html' => null]);

        return back()->with('status', 'Partner profile updated successfully.');
    }

    private function validateBuilder(Request $request, bool $logoRequired = false): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:2000'],
            'years_experience' => ['required', 'string', 'max:60'],
            'sqft_delivered' => ['required', 'string', 'max:60'],
            'happy_families' => ['required', 'string', 'max:60'],
            'benefits' => ['required', 'array', 'size:3'],
            'benefits.*.title' => ['required', 'string', 'max:255'],
            'benefits.*.description' => ['required', 'string', 'max:1000'],
            'logo' => [$logoRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);
    }

    public function destroyBuilder(Builder $builder): RedirectResponse
    {
        $builder->load('projects');
        $pageIds = $builder->projects->pluck('page_id')->push($builder->page_id)->filter()->all();
        $assets = $builder->projects->flatMap(fn (Project $project) => array_merge(
            [$project->hero_image],
            $project->gallery_images ?? []
        ))->push($builder->logo_path)->filter()->all();

        DB::transaction(function () use ($builder, $pageIds): void {
            $builder->delete();
            Page::whereIn('id', $pageIds)->delete();
        });
        $this->deleteCatalogAssets($assets);

        return redirect()->route('admin.catalog.index')->with('status', 'Partner and all of its projects were deleted.');
    }

    public function toggleBuilder(Request $request, Builder $builder): RedirectResponse
    {
        $builder->update(['active' => $request->boolean('active')]);

        return back()->with('status', $builder->name.' is now '.($builder->active ? 'active.' : 'inactive.'));
    }

    public function createProject(): View
    {
        return view('admin.catalog.project-edit', [
            'project' => new Project(['active' => true, 'sort_order' => 1]),
            'builders' => Builder::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function storeProject(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['active'] = true;
        $data['hero_image'] = $this->storeImage($request->file('hero'), 'project');
        $data['gallery_images'] = $this->storeGallery($request);
        $project = Project::create($data);
        $page = Page::create([
            'slug' => 'project-'.$project->slug, 'title' => 'Project · '.$project->name,
            'uri' => 'projects/'.$project->slug, 'kind' => 'project',
        ]);
        $project->update(['page_id' => $page->id]);

        return redirect()->route('admin.catalog.projects.edit', $project)->with('status', 'Project created successfully.');
    }

    public function editProject(Project $project): View
    {
        return view('admin.catalog.project-edit', [
            'project' => $project,
            'builders' => Builder::orderBy('name')->get(),
        ]);
    }

    public function updateProject(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validateProject($request, false);
        $data['active'] = $project->active;
        if ($request->hasFile('hero')) {
            $data['hero_image'] = $this->storeImage($request->file('hero'), 'project');
        }
        $existing = collect($project->gallery_images ?? [])
            ->reject(fn ($path) => in_array($path, (array) $request->input('remove_gallery', []), true))
            ->values()->all();
        $data['gallery_images'] = array_values(array_merge($existing, $this->storeGallery($request)));
        $project->update($data);
        $project->page?->update(['title' => 'Project · '.$project->name, 'content_html' => null]);

        return back()->with('status', 'Project updated successfully.');
    }

    public function destroyProject(Project $project): RedirectResponse
    {
        $pageId = $project->page_id;
        $assets = array_filter(array_merge([$project->hero_image], $project->gallery_images ?? []));
        DB::transaction(function () use ($project, $pageId): void {
            $project->delete();
            if ($pageId) {
                Page::whereKey($pageId)->delete();
            }
        });
        $this->deleteCatalogAssets($assets);

        return redirect()->route('admin.catalog.index')->with('status', 'Project deleted successfully.');
    }

    public function toggleProject(Request $request, Project $project): RedirectResponse
    {
        $project->update(['active' => $request->boolean('active')]);

        return back()->with('status', $project->name.' is now '.($project->active ? 'active.' : 'inactive.'));
    }

    private function validateProject(Request $request, bool $heroRequired = true): array
    {
        return $request->validate([
            'builder_id' => ['required', 'exists:builders,id'],
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'starting_price' => ['required', 'string', 'max:100'],
            'rera_number' => ['nullable', 'string', 'max:100'],
            'configuration' => ['required', 'string', 'max:255'],
            'carpet_area' => ['required', 'string', 'max:255'],
            'possession' => ['nullable', 'string', 'max:100'],
            'elevation' => ['nullable', 'string', 'max:100'],
            'total_units' => ['nullable', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:2000'],
            'overview' => ['required', 'string', 'max:5000'],
            'highlights_text' => ['required', 'string', 'max:4000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'hero' => [$heroRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'gallery' => ['nullable', 'array', 'max:12'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]) + ['highlights' => collect(preg_split('/\r\n|\r|\n/', (string) $request->input('highlights_text')))->map(fn ($line) => trim($line))->filter()->values()->all()];
    }

    private function storeImage($file, string $prefix): string
    {
        $directory = public_path('assets/uploads/catalog');
        File::ensureDirectoryExists($directory);
        $name = $prefix.'-'.now()->format('YmdHis').'-'.Str::random(8).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $name);
        return 'assets/uploads/catalog/'.$name;
    }

    private function storeGallery(Request $request): array
    {
        return collect($request->file('gallery', []))->map(fn ($file) => $this->storeImage($file, 'gallery'))->all();
    }

    private function deleteCatalogAssets(array $paths): void
    {
        foreach ($paths as $path) {
            if (is_string($path) && str_starts_with($path, 'assets/uploads/catalog/')) {
                File::delete(public_path($path));
            }
        }
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'project';
        $slug = $base;
        $number = 2;
        while (Project::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$number++;
        }
        return $slug;
    }

    private function uniqueBuilderSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'partner';
        $slug = $base;
        $number = 2;
        while (Builder::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$number++;
        }
        return $slug;
    }
}
