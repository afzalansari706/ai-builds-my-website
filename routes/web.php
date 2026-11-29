<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\WebsiteDesignController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\EnquiryDashboardController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LaravelWebsiteGenerationController;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (auth()->check()) {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (auth()->user()->role === 'owner') {
            return redirect()->route('owner.dashboard');
        }

    }

    return redirect()->route('login');

});

Route::get('/sites/{slug}', [
    WebsiteController::class,
    'publicShow'
])->name('sites.show');

Route::post('/sites/{slug}/enquiries', [
    EnquiryController::class,
    'store'
])->name('enquiries.store');


/*
|--------------------------------------------------------------------------
| Owner Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:owner'])->group(function () {

    Route::get('/owner/dashboard', [
        OwnerDashboardController::class,
        'index'
    ])->name('owner.dashboard');


    // Business Management

    Route::get('/business/create', [BusinessController::class, 'create'])
        ->name('businesses.create');

    Route::post('/business', [BusinessController::class, 'store'])
        ->name('businesses.store');

    Route::get('/business/{business}', [BusinessController::class, 'show'])
        ->name('businesses.show');

    Route::delete('/business/{business}', [
        BusinessController::class,
        'destroy'
    ])->name('businesses.destroy');

    Route::post('/business/{business}/sources', [BusinessController::class, 'storeSource'])
        ->name('businesses.sources.store');

    Route::post('/business/{business}/upload', [BusinessController::class, 'uploadFile'])
        ->name('businesses.upload');

    Route::get('/business/{business}/facts', [BusinessController::class, 'reviewFacts'])
        ->name('businesses.facts.review');

    Route::post('/business/{business}/facts/{fact}/confirm', [BusinessController::class, 'confirmFact'])
        ->name('businesses.facts.confirm');

    Route::post('/business/{business}/facts/{fact}/reject', [BusinessController::class, 'rejectFact'])
        ->name('businesses.facts.reject');


    // Gemini Website Generation

    Route::post('/business/{business}/generate-website', [
        BusinessController::class,
        'generateWebsite'
    ])->name('businesses.website.generate');


    // Laravel Website Generation (No Gemini API)

    Route::post(
        '/business/{business}/generate-website/laravel',
        LaravelWebsiteGenerationController::class
    )->name('businesses.website.generate.laravel');


    // Product Catalogue

    Route::get('/business/{business}/products', [
        ProductController::class,
        'index'
    ])->name('businesses.products.index');

    Route::get('/business/{business}/products/{product}/edit', [
        ProductController::class,
        'edit'
    ])->name('businesses.products.edit');

    Route::put('/business/{business}/products/{product}', [
        ProductController::class,
        'update'
    ])->name('businesses.products.update');

    Route::delete('/business/{business}/products/{product}', [
        ProductController::class,
        'destroy'
    ])->name('businesses.products.destroy');
    Route::get('/business/{business}/products/create', [
    ProductController::class,
    'create'
    ])->name('businesses.products.create');

    Route::post('/business/{business}/products', [
    ProductController::class,
    'store'
    ])->name('businesses.products.store');


    // Website Management

    Route::get('/website/{website}/preview', [
        WebsiteController::class,
        'preview'
    ])->name('websites.preview');

    Route::get('/website/{website}/edit', [
        WebsiteController::class,
        'edit'
    ])->name('websites.edit');

    Route::put('/website/{website}', [
        WebsiteController::class,
        'update'
    ])->name('websites.update');


    // Website Design Customizer

    Route::put('/website/{website}/design', [
        WebsiteDesignController::class,
        'update'
    ])->name('websites.design.update');

    Route::post('/website/{website}/publish', [
        WebsiteController::class,
        'publish'
    ])->name('websites.publish');

    Route::post('/website/{website}/unpublish', [
        WebsiteController::class,
        'unpublish'
    ])->name('websites.unpublish');


    // Enquiry Management

    Route::get('/businesses/{business}/enquiries', [
        EnquiryDashboardController::class,
        'index'
    ])->name('businesses.enquiries');

    Route::patch('/enquiries/{enquiry}/status', [
        EnquiryDashboardController::class,
        'updateStatus'
    ])->name('enquiries.update-status');

});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [
        AdminDashboardController::class,
        'index'
    ])->name('admin.dashboard');

});