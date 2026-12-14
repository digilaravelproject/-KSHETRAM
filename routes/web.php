<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CallRequestController as AdminCallRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\CallRequestController;
use App\Http\Controllers\FrontendPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn (FrontendPageController $controller) => $controller->show('home'))->name('home');

$frontendPages = [
    'about.php' => ['about', 'frontend.about'],
    'channel-partners.php' => ['channel-partners', 'frontend.partners'],
    'services.php' => ['services', 'frontend.services'],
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
        Route::get('call-requests', [AdminCallRequestController::class, 'index'])->name('call-requests.index');
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
    });
});
