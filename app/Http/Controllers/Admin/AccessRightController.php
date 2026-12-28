<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminAccountCreated;
use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccessRightController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        return view('admin.access-rights.index', [
            'search' => $search,
            'admins' => Admin::query()
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                }))
                ->orderByDesc('is_super_admin')->orderBy('name')->paginate(12)->withQueryString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAdmin($request);
        $password = Str::studly(preg_replace('/[^\pL\pN]+/u', ' ', $data['name'])).'@123';

        DB::transaction(function () use ($data, $password): void {
            $admin = Admin::create($data + [
                'password' => $password,
                'active' => true,
                'is_super_admin' => false,
                'permissions' => [],
            ]);

            Mail::to($admin->email)->send(new AdminAccountCreated($admin->name, $admin->email, $password));
        });

        return back()->with('status', 'Staff role created and login credentials were sent to '.$data['email'].'.');
    }

    public function update(Request $request, Admin $admin): RedirectResponse
    {
        $this->ensureManageable($admin);
        $admin->update($this->validateAdmin($request, $admin));

        return back()->with('status', 'Staff details updated successfully.');
    }

    public function toggle(Request $request, Admin $admin): RedirectResponse
    {
        $this->ensureManageable($admin);
        abort_if($request->user('admin')->is($admin), 422, 'You cannot deactivate your own account.');
        $admin->update(['active' => $request->boolean('active')]);

        return back()->with('status', $admin->name.' is now '.($admin->active ? 'active.' : 'inactive.'));
    }

    public function permissions(Admin $admin): View
    {
        return view('admin.access-rights.permissions', [
            'admin' => $admin,
            'groups' => config('admin-permissions'),
        ]);
    }

    public function updatePermission(Request $request, Admin $admin): JsonResponse|RedirectResponse
    {
        $this->ensureManageable($admin);
        $known = collect(config('admin-permissions'))->flatMap(fn ($permissions) => array_keys($permissions))->all();
        $data = $request->validate([
            'permission' => ['required', 'string', Rule::in($known)],
            'enabled' => ['required', 'boolean'],
        ]);
        $permissions = collect($admin->permissions ?? []);
        $permissions = $data['enabled']
            ? $permissions->push($data['permission'])->unique()->values()
            : $permissions->reject(fn ($permission) => $permission === $data['permission'])->values();
        $admin->update(['permissions' => $permissions->all()]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Permission updated.', 'enabled' => (bool) $data['enabled']]);
        }

        return back()->with('status', 'Permission updated successfully.');
    }

    public function destroy(Request $request, Admin $admin): RedirectResponse
    {
        $this->ensureManageable($admin);
        abort_if($request->user('admin')->is($admin), 422, 'You cannot delete your own account.');
        $name = $admin->name;
        $admin->delete();

        return back()->with('status', $name.' was deleted.');
    }

    private function validateAdmin(Request $request, ?Admin $admin = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins')->ignore($admin?->id)],
            'phone' => ['required', 'string', 'max:30'],
        ]);
    }

    private function ensureManageable(Admin $admin): void
    {
        abort_if($admin->is_super_admin, 403, 'The super administrator account cannot be changed here.');
    }
}
