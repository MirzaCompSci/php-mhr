<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------------------
// Admin routes
// ---------------------------------------------------------------------------
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\CardGridSectionsController;
use App\Http\Controllers\Admin\CoreProgramsController;
use App\Http\Controllers\Admin\HeroImagesController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\SectionsController;

Route::prefix('admin')->name('admin.')->group(function () {
	Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
	Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:admin-login')->name('login.post');
	Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

	Route::middleware('admin.auth')->group(function () {
		Route::get('/',            [DashboardController::class,  'index'])->name('dashboard');

		Route::get('/navigation',  [NavigationController::class, 'edit'])->name('navigation.edit');
		Route::post('/navigation', [NavigationController::class, 'update'])->name('navigation.update');

		Route::get('/footer',      [FooterController::class,     'edit'])->name('footer.edit');
		Route::post('/footer',     [FooterController::class,     'update'])->name('footer.update');

		Route::get('/core-programs',  [CoreProgramsController::class, 'edit'])->name('core-programs.edit');
		Route::post('/core-programs', [CoreProgramsController::class, 'update'])->name('core-programs.update');

		Route::get('/hero-images',           [HeroImagesController::class, 'edit'])->name('hero-images.edit');
		Route::post('/hero-images/upload',   [HeroImagesController::class, 'upload'])->name('hero-images.upload');
		Route::post('/hero-images/reorder',  [HeroImagesController::class, 'reorder'])->name('hero-images.reorder');
		Route::delete('/hero-images',        [HeroImagesController::class, 'destroy'])->name('hero-images.destroy');
		Route::get('/card-sections/{key}',  [CardGridSectionsController::class, 'edit'])->name('card-sections.edit');
		Route::post('/card-sections/{key}', [CardGridSectionsController::class, 'update'])->name('card-sections.update');

		Route::get('/pages',       [PagesController::class, 'index'])->name('pages.index');
		Route::get('/pages/new',   [PagesController::class, 'create'])->name('pages.create');
		Route::post('/pages',      [PagesController::class, 'store'])->name('pages.store');
		Route::get('/pages/{index}',    [PagesController::class, 'edit'])->name('pages.edit')->where('index', '\d+');
		Route::post('/pages/{index}',   [PagesController::class, 'update'])->name('pages.update')->where('index', '\d+');
		Route::delete('/pages/{index}', [PagesController::class, 'destroy'])->name('pages.destroy')->where('index', '\d+');

		Route::get('/pages/{pageIndex}/sections/new',               [SectionsController::class, 'create'])->name('sections.create')->where('pageIndex', '\d+');
		Route::post('/pages/{pageIndex}/sections',                  [SectionsController::class, 'store'])->name('sections.store')->where('pageIndex', '\d+');
		Route::get('/pages/{pageIndex}/sections/{sectionIndex}',    [SectionsController::class, 'edit'])->name('sections.edit')->where('pageIndex', '\d+')->where('sectionIndex', '\d+');
		Route::post('/pages/{pageIndex}/sections/{sectionIndex}',   [SectionsController::class, 'update'])->name('sections.update')->where('pageIndex', '\d+')->where('sectionIndex', '\d+');
		Route::delete('/pages/{pageIndex}/sections/{sectionIndex}', [SectionsController::class, 'destroy'])->name('sections.destroy')->where('pageIndex', '\d+')->where('sectionIndex', '\d+');
		Route::post('/pages/{pageIndex}/sections/{sectionIndex}/up',  [SectionsController::class, 'moveUp'])->name('sections.moveUp')->where('pageIndex', '\d+')->where('sectionIndex', '\d+');
		Route::post('/pages/{pageIndex}/sections/{sectionIndex}/down',[SectionsController::class, 'moveDown'])->name('sections.moveDown')->where('pageIndex', '\d+')->where('sectionIndex', '\d+');
	});
});

Route::get('/', [PageController::class, 'show']);
Route::get('/{path}', [PageController::class, 'show'])->where('path', '.*');
