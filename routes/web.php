<?php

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

    Route::middleware('auth:admin')->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('appearance/themes', [AdminPageController::class, 'themes'])->name('themes.index');
        Route::get('appearance/themes/default/customize/{page}', [AdminPageController::class, 'edit'])->name('themes.customize');
        Route::get('pages/{page}', [AdminPageController::class, 'show'])->name('pages.show');
        Route::get('pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
        Route::get('pages/{page}/document', [AdminPageController::class, 'document'])->name('pages.document');
        Route::put('pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');
        Route::post('page-media', [AdminPageController::class, 'upload'])->name('pages.upload');
        Route::get('catalog', [AdminCatalogController::class, 'index'])->name('catalog.index');
        Route::get('catalog/partners/create', [AdminCatalogController::class, 'createBuilder'])->name('catalog.builders.create');
        Route::post('catalog/partners', [AdminCatalogController::class, 'storeBuilder'])->name('catalog.builders.store');
        Route::get('catalog/builders/{builder}/edit', [AdminCatalogController::class, 'editBuilder'])->name('catalog.builders.edit');
        Route::put('catalog/builders/{builder}', [AdminCatalogController::class, 'updateBuilder'])->name('catalog.builders.update');
        Route::patch('catalog/partners/{builder}/status', [AdminCatalogController::class, 'toggleBuilder'])->name('catalog.builders.status');
        Route::delete('catalog/partners/{builder}', [AdminCatalogController::class, 'destroyBuilder'])->name('catalog.builders.destroy');
        Route::get('catalog/projects/create', [AdminCatalogController::class, 'createProject'])->name('catalog.projects.create');
        Route::post('catalog/projects', [AdminCatalogController::class, 'storeProject'])->name('catalog.projects.store');
        Route::get('catalog/projects/{project}/edit', [AdminCatalogController::class, 'editProject'])->name('catalog.projects.edit');
        Route::put('catalog/projects/{project}', [AdminCatalogController::class, 'updateProject'])->name('catalog.projects.update');
        Route::patch('catalog/projects/{project}/status', [AdminCatalogController::class, 'toggleProject'])->name('catalog.projects.status');
        Route::delete('catalog/projects/{project}', [AdminCatalogController::class, 'destroyProject'])->name('catalog.projects.destroy');
        Route::get('call-requests', [AdminCallRequestController::class, 'index'])->name('call-requests.index');
        Route::get('project-enquiries', [AdminProjectEnquiryController::class, 'index'])->name('project-enquiries.index');
        Route::get('project-enquiries/{projectEnquiry}', [AdminProjectEnquiryController::class, 'show'])->name('project-enquiries.show');
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
    });
});
