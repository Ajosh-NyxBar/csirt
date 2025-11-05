<?php

use App\Models\Post;
use App\Models\Footer;
use App\Models\Profil;
use App\Models\Category;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\DashboardPostController;
use App\Http\Controllers\GuidanceController;
use App\Http\Controllers\ImagePropertyController;
use App\Http\Controllers\KeyController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\Dashboard\TicketController;
use App\Http\Controllers\Dashboard\TicketCategoryController;
use App\Http\Controllers\Dashboard\TicketResponseController;
use App\Http\Controllers\DinasReportController;
use App\Models\File;
use App\Models\Guidance;
use App\Models\ImageProperty;
use App\Models\Key;
use App\Models\Service;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {

    return view('home', [
        "includeHero" => true,
        'footers' => Footer::latest()->get(),
        'profils' => Profil::latest()->get(),
        'categories' => Category::all(),
        'posts' => Post::where('published', true)->latest()->get(),
        'files' => File::latest()->get(),
        'keys' => Key::latest()->get(),
        'propertiez'  => ImageProperty::where('property', 'Banner')->latest()->get(),
        'properties' => ImageProperty::where('property', 'Logo')->latest()->get()
    ]);
})->name('home')->middleware(Spatie\Csp\AddCspHeaders::class);

Route::get('/profil', function () {
    return view('profil', [
        "includeHero" => false,
        'footers' => Footer::latest()->get(),
        'categories' => Category::all(),
        'profils' => Profil::latest()->get(),
        'posts' => Post::where('published', true)->latest()->get(),
        'files' => File::latest()->get(),
        'keys' => Key::latest()->get(),
        'propertiez'  => ImageProperty::where('property', 'Banner')->latest()->get(),
        'properties' => ImageProperty::where('property', 'Logo')->latest()->get(),
        'teamMembers' => ImageProperty::where('property', 'Team')->latest()->take(5)->get()
    ]);
})->middleware(Spatie\Csp\AddCspHeaders::class);

Route::get('/file', function(){
    return view('file', [
        "includeHero" => false,
        'footers' => Footer::latest()->get(),
        'categories' => Category::all(),
        'profils' => Profil::latest()->get(),
        'posts' => Post::where('published', true)->latest()->get(),
        'files' => File::latest()->get(),
        'keys' => Key::latest()->get(),
        'propertiez'  => ImageProperty::where('property', 'Banner')->latest()->get(),
        'properties' => ImageProperty::where('property', 'Logo')->latest()->get()
    ]);
})->middleware(Spatie\Csp\AddCspHeaders::class);

Route::get('/service', function(){
    return view('service', [
        "includeHero" => false,
        'footers' => Footer::latest()->get(),
        'categories' => Category::all(),
        'profils' => Profil::latest()->get(),
        'posts' => Post::where('published', true)->latest()->get(),
        'files' => File::latest()->get(),
        'keys' => Key::latest()->get(),
        'services' => Service::latest()->get(),
        'propertiez'  => ImageProperty::where('property', 'Banner')->latest()->get(),
        'properties' => ImageProperty::where('property', 'Logo')->latest()->get()
    ]);
})->middleware(Spatie\Csp\AddCspHeaders::class);

Route::get('/guidance', function(){
    return view('guidance', [
        "includeHero" => false,
        'footers' => Footer::latest()->get(),
        'categories' => Category::all(),
        'profils' => Profil::latest()->get(),
        'posts' => Post::where('published', true)->latest()->get(),
        'files' => File::latest()->get(),
        'keys' => Key::latest()->get(),
        'services' => Service::latest()->get(),
        'propertiez'  => ImageProperty::where('property', 'Banner')->latest()->get(),
        'properties' => ImageProperty::where('property', 'Logo')->latest()->get(),
        'guidances' => Guidance::paginate(7)
    ]);
})->middleware(Spatie\Csp\AddCspHeaders::class);

Route::get('/contact', function(){
    return view('contact', [
        "includeHero" => false,
        'footers' => Footer::latest()->get(),
        'categories' => Category::all(),
        'profils' => Profil::latest()->get(),
        'posts' => Post::where('published', true)->latest()->get(),
        'files' => File::latest()->get(),
        'keys' => Key::latest()->get(),
        'services' => Service::latest()->get(),
        'propertiez'  => ImageProperty::where('property', 'Banner')->latest()->get(),
        'properties' => ImageProperty::where('property', 'Logo')->latest()->get()
    ]);
})->name('contact')->middleware(Spatie\Csp\AddCspHeaders::class);

// Contact form submission
Route::post('/contact', [ContactController::class, 'sendEmail'])->name('contact.send');

// Test route for debugging
Route::get('/test-contact', function() {
    try {
        \Illuminate\Support\Facades\Mail::raw('Test email dari Laravel', function ($mail) {
            $mail->to('csirt@purwakartakab.go.id', 'Test Recipient')
                 ->subject('Test Email')
                 ->from('noreply@purwakartakab.go.id', 'Laravel Test');
        });
        return 'Email sent successfully (check logs since MAIL_MAILER=log)';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Dinas Portal (replacement for public ticket)
Route::get('/dinas-portal', function() {
    return view('dinas-portal', [
        "includeHero" => false,
        'footers' => Footer::latest()->get(),
        'categories' => Category::all(),
        'profils' => Profil::latest()->get(),
        'posts' => Post::where('published', true)->latest()->get(),
        'files' => File::latest()->get(),
        'keys' => Key::latest()->get(),
        'propertiez'  => ImageProperty::where('property', 'Banner')->latest()->get(),
        'properties' => ImageProperty::where('property', 'Logo')->latest()->get()
    ]);
})->name('dinas.portal')->middleware(Spatie\Csp\AddCspHeaders::class);

// Redirect old public ticket routes to dinas portal
Route::redirect('/report-incident', '/dinas-portal', 301);
Route::redirect('/track-ticket', '/dinas-portal', 301);


Route::get('/csirt-login', [LoginController::class, 'index'])->name('login')->middleware('white.list','guest',Spatie\Csp\AddCspHeaders::class);
Route::post('/login', [LoginController::class, 'authenticate'])->middleware('throttle:5,1'); // Rate limit: 5 attempts per minute
Route::get('/login/reload-captcha', [LoginController::class, 'reloadCaptcha']);
Route::post('/logout', [LoginController::class, 'logout']);


Route::get('/register', [RegisterController::class, 'index'])->middleware('admin');
Route::get('/register/showChangePasswordGet', [RegisterController::class, 'showChangePasswordGet'])->middleware(Spatie\Csp\AddCspHeaders::class,'auth');
Route::post('/register/showChangePasswordGet', [RegisterController::class, 'changePasswordUser'])->middleware('auth');
Route::post('/register', [RegisterController::class, 'store'])->middleware('admin');


Route::resource('/posts', PostController::class)->only(['index', 'show'])->middleware(Spatie\Csp\AddCspHeaders::class);

Route::get('/dashboard', function(){
    $user = Auth::user();
    
    // Redirect user biasa (bukan admin/superadmin) langsung ke dinas reports
    if (!$user->is_admin && !$user->is_superadmin) {
        return redirect()->route('dinas-reports.index');
    }
    
    // Admin dan superadmin tetap ke dashboard utama
    return view ('dashboard.index',[
        'properties' => ImageProperty::where('property', 'Logo')->latest()->get(),
        'profils' => Profil::latest()->get(),   
    ]);
})->middleware('auth');


Route::get('/dashboard/posts/checkSlug', [DashboardPostController::class, 'checkSlug'])->middleware('admin');
Route::resource('/dashboard/posts', DashboardPostController::class)->middleware('admin');

Route::get('/dashboard/categories/checkSlug', [AdminCategoryController::class, 'checkSlug'])->middleware('auth');
Route::resource('/dashboard/categories', AdminCategoryController::class)->except('show')->middleware('admin');

Route::resource('/dashboard/footers', FooterController::class)->except('show')->middleware('admin');

Route::resource('/dashboard/properties', ImagePropertyController::class)->except('show')->middleware('admin');
// 

Route::resource('/dashboard/profils', ProfilController::class)->middleware('admin');

Route::resource('/dashboard/files', FileController::class)->only(['index', 'create', 'store', 'destroy'])->middleware('admin');

Route::resource('/dashboard/users', UserManagementController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])->middleware(['auth', Spatie\Csp\AddCspHeaders::class, 'superadmin']);

Route::resource('/dashboard/services', ServiceController::class)->middleware('admin');

Route::resource('/dashboard/keys', KeyController::class)->only(['index', 'create', 'store', 'destroy'])->middleware('admin');

Route::resource('/dashboard/guidances', GuidanceController::class)->except('show')->middleware('admin');

// Ticketing System Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard Tickets
    Route::resource('/dashboard/tickets', TicketController::class)->names([
        'index' => 'dashboard.tickets.index',
        'create' => 'dashboard.tickets.create',
        'store' => 'dashboard.tickets.store',
        'show' => 'dashboard.tickets.show',
        'edit' => 'dashboard.tickets.edit',
        'update' => 'dashboard.tickets.update',
        'destroy' => 'dashboard.tickets.destroy'
    ]);
    
    // Add ticket response
    Route::post('/dashboard/tickets/{ticket}/responses', [TicketController::class, 'addResponse'])
         ->name('dashboard.tickets.addResponse');
    
    // Ticket responses
    Route::resource('/dashboard/ticket-responses', TicketResponseController::class)->only([
        'store', 'edit', 'update', 'destroy'
    ])->names([
        'store' => 'dashboard.ticket-responses.store',
        'edit' => 'dashboard.ticket-responses.edit',
        'update' => 'dashboard.ticket-responses.update',
        'destroy' => 'dashboard.ticket-responses.destroy'
    ]);

    // Ticket bulk actions
    Route::post('/dashboard/tickets/bulk-action', [TicketController::class, 'bulkAction'])
        ->name('dashboard.tickets.bulk-action');

    // Ticket attachments download
    Route::get('/dashboard/tickets/{ticket}/attachments/{index}', [TicketController::class, 'downloadAttachment'])
        ->name('dashboard.tickets.download-attachment');

    // Ticket Categories (Admin only)
    Route::middleware(['admin'])->group(function () {
        Route::resource('/dashboard/ticket-categories', TicketCategoryController::class)->names([
            'index' => 'dashboard.ticket-categories.index',
            'create' => 'dashboard.ticket-categories.create',
            'store' => 'dashboard.ticket-categories.store',
            'show' => 'dashboard.ticket-categories.show',
            'edit' => 'dashboard.ticket-categories.edit',
            'update' => 'dashboard.ticket-categories.update',
            'destroy' => 'dashboard.ticket-categories.destroy'
        ]);
    });
});

// Dinas Reports Routes (menggantikan public ticketing)
Route::middleware(['auth'])->group(function () {
    // Export PDF route (must be before resource routes) - Only for superadmin
    Route::get('/dashboard/dinas-reports/export/pdf', [DinasReportController::class, 'exportPdf'])->name('dinas-reports.export-pdf')->middleware('superadmin');
    
    Route::resource('/dashboard/dinas-reports', DinasReportController::class)->names([
        'index' => 'dinas-reports.index',
        'create' => 'dinas-reports.create', 
        'store' => 'dinas-reports.store',
        'show' => 'dinas-reports.show',
        'edit' => 'dinas-reports.edit',
        'update' => 'dinas-reports.update',
        'destroy' => 'dinas-reports.destroy'
    ])->except(['destroy']);
    
    // Delete route - Only for superadmin
    Route::delete('/dashboard/dinas-reports/{dinas_report}', [DinasReportController::class, 'destroy'])
         ->name('dinas-reports.destroy')
         ->middleware('superadmin');
});

// Incident Reports Routes
Route::middleware(['auth'])->group(function () {
    // Export PDF route (must be before resource routes)
    Route::get('/dashboard/incident-reports/export/pdf', [\App\Http\Controllers\IncidentReportController::class, 'exportPdf'])->name('incident-reports.export-pdf');
    
    Route::resource('/dashboard/incident-reports', \App\Http\Controllers\IncidentReportController::class)->names([
        'index' => 'incident-reports.index',
        'create' => 'incident-reports.create', 
        'store' => 'incident-reports.store',
        'show' => 'incident-reports.show',
        'edit' => 'incident-reports.edit',
        'update' => 'incident-reports.update',
        'destroy' => 'incident-reports.destroy'
    ]);
});