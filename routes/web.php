<?php

use App\Http\Controllers\Admin\AccessRightController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CallRequestController as AdminCallRequestController;
use App\Http\Controllers\Admin\CatalogController as AdminCatalogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectEnquiryController as AdminProjectEnquiryController;
use App\Http\Controllers\BuilderController;
use App\Http\Controllers\CallRequestController;
use App\Http\Controllers\FrontendPageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn (FrontendPageController $controller) => $controller->show('home'))->name('home');

$frontendPages = [
    'about.php' => ['about', 'frontend.about'],
    'channel-partners.php' => ['channel-partners', 'frontend.partners'],
    'services.php' => ['services', 'frontend.services'],
    'process-and-guidance.php' => ['process-and-guidance', 'frontend.process-and-guidance'],
    'explore-opportunities.php' => ['explore-opportunities', 'frontend.explore-opportunities'],
    'how-we-work.php' => ['how-we-work', 'frontend.how'],
    'packages.php' => ['packages', 'frontend.packages'],
    'contact.php' => ['contact', 'frontend.contact'],
];

foreach ($frontendPages as $uri => [$slug, $name]) {
    Route::get($uri, fn (FrontendPageController $controller) => $controller->show($slug))->name($name);
}

Route::get('privacy-policy', fn (FrontendPageController $controller) => $controller->show('privacy-policy'))->name('frontend.privacy');
Route::get('disclaimer', fn (FrontendPageController $controller) => $controller->show('disclaimer'))->name('frontend.disclaimer');
Route::get('terms-and-conditions', fn (FrontendPageController $controller) => $controller->show('terms-and-conditions'))->name('frontend.terms');
Route::post('call-requests', [CallRequestController::class, 'store'])->name('call-requests.store');
Route::get('builders/{builder}', [BuilderController::class, 'show'])->name('builders.show');
Route::get('projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::post('projects/{project}/enquiries', [ProjectController::class, 'enquire'])
    ->middleware('throttle:6,1')->name('projects.enquiries.store');

Route::redirect('projects.php', '/#partner-projects');
Route::redirect('partner.php', '/channel-partners.php');
Route::redirect('project.php', '/#partner-projects');
Route::redirect('enrol.php', '/packages.php#enrol');
Route::post('form-handler.php', fn () => response()->json(['success' => true]));

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AuthController::class, 'create'])->name('login');
    Route::post('/', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');

    Route::middleware(['auth:admin', 'admin.active'])->group(function () {
        Route::get('dashboard', DashboardController::class)->middleware('admin.permission:dashboard.view')->name('dashboard');
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('appearance/themes', [AdminPageController::class, 'themes'])->middleware('admin.permission:website.view')->name('themes.index');
        Route::get('appearance/themes/default/customize/{page}', [AdminPageController::class, 'edit'])->middleware('admin.permission:website.edit')->name('themes.customize');
        Route::get('pages/{page}', [AdminPageController::class, 'show'])->middleware('admin.permission:website.view')->name('pages.show');
        Route::get('pages/{page}/edit', [AdminPageController::class, 'edit'])->middleware('admin.permission:website.edit')->name('pages.edit');
        Route::get('pages/{page}/document', [AdminPageController::class, 'document'])->middleware('admin.permission:website.view')->name('pages.document');
        Route::put('pages/{page}', [AdminPageController::class, 'update'])->middleware('admin.permission:website.edit')->name('pages.update');
        Route::post('page-media', [AdminPageController::class, 'upload'])->middleware('admin.permission:website.edit')->name('pages.upload');
        Route::get('catalog', [AdminCatalogController::class, 'index'])->middleware('admin.permission:catalog.view')->name('catalog.index');
        Route::get('catalog/partners/create', [AdminCatalogController::class, 'createBuilder'])->middleware('admin.permission:catalog.create')->name('catalog.builders.create');
        Route::post('catalog/partners', [AdminCatalogController::class, 'storeBuilder'])->middleware('admin.permission:catalog.create')->name('catalog.builders.store');
        Route::get('catalog/builders/{builder}/edit', [AdminCatalogController::class, 'editBuilder'])->middleware('admin.permission:catalog.edit')->name('catalog.builders.edit');
        Route::put('catalog/builders/{builder}', [AdminCatalogController::class, 'updateBuilder'])->middleware('admin.permission:catalog.edit')->name('catalog.builders.update');
        Route::patch('catalog/partners/{builder}/status', [AdminCatalogController::class, 'toggleBuilder'])->middleware('admin.permission:catalog.edit')->name('catalog.builders.status');
        Route::delete('catalog/partners/{builder}', [AdminCatalogController::class, 'destroyBuilder'])->middleware('admin.permission:catalog.delete')->name('catalog.builders.destroy');
        Route::get('catalog/projects/create', [AdminCatalogController::class, 'createProject'])->middleware('admin.permission:catalog.create')->name('catalog.projects.create');
        Route::post('catalog/projects', [AdminCatalogController::class, 'storeProject'])->middleware('admin.permission:catalog.create')->name('catalog.projects.store');
        Route::get('catalog/projects/{project}/edit', [AdminCatalogController::class, 'editProject'])->middleware('admin.permission:catalog.edit')->name('catalog.projects.edit');
        Route::put('catalog/projects/{project}', [AdminCatalogController::class, 'updateProject'])->middleware('admin.permission:catalog.edit')->name('catalog.projects.update');
        Route::patch('catalog/projects/{project}/status', [AdminCatalogController::class, 'toggleProject'])->middleware('admin.permission:catalog.edit')->name('catalog.projects.status');
        Route::delete('catalog/projects/{project}', [AdminCatalogController::class, 'destroyProject'])->middleware('admin.permission:catalog.delete')->name('catalog.projects.destroy');
        Route::get('call-requests', [AdminCallRequestController::class, 'index'])->middleware('admin.permission:call_requests.view')->name('call-requests.index');
        Route::get('project-enquiries', [AdminProjectEnquiryController::class, 'index'])->middleware('admin.permission:project_enquiries.view')->name('project-enquiries.index');
        Route::get('project-enquiries/{projectEnquiry}', [AdminProjectEnquiryController::class, 'show'])->middleware('admin.permission:project_enquiries.view')->name('project-enquiries.show');
        Route::get('access-rights', [AccessRightController::class, 'index'])->middleware('admin.permission:access_rights.view')->name('access-rights.index');
        Route::post('access-rights', [AccessRightController::class, 'store'])->middleware('admin.permission:access_rights.create')->name('access-rights.store');
        Route::put('access-rights/{admin}', [AccessRightController::class, 'update'])->middleware('admin.permission:access_rights.edit')->name('access-rights.update');
        Route::patch('access-rights/{admin}/status', [AccessRightController::class, 'toggle'])->middleware('admin.permission:access_rights.edit')->name('access-rights.status');
        Route::get('access-rights/{admin}/permissions', [AccessRightController::class, 'permissions'])->middleware('admin.permission:access_rights.permissions')->name('access-rights.permissions');
        Route::patch('access-rights/{admin}/permissions', [AccessRightController::class, 'updatePermission'])->middleware('admin.permission:access_rights.permissions')->name('access-rights.permissions.update');
        Route::delete('access-rights/{admin}', [AccessRightController::class, 'destroy'])->middleware('admin.permission:access_rights.delete')->name('access-rights.destroy');
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
    });
});
