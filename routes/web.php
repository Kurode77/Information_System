<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Models\CareerOpportunity;
use App\Models\InternshipProgram;
use App\Models\News;
use App\Models\AboutPageContent;
use App\Models\ContactInformation;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSettings;
use App\Models\User;
use App\Models\JobApplication;
use App\Models\InternshipRegistration;

/*
|--------------------------------------------------------------------------
| Web Routes for CDC Polibatam
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/career-opportunities', [HomeController::class, 'careerOpportunities'])->name('career-opportunities');
Route::get('/career-opportunities/{id}', [HomeController::class, 'showCareerOpportunity'])->name('career-opportunity.show');
Route::get('/internship-programs', [HomeController::class, 'internshipPrograms'])->name('internship-programs');
Route::get('/internship-programs/{id}', [HomeController::class, 'showInternshipProgram'])->name('internship-program.show');
Route::get('/news', [HomeController::class, 'news'])->name('news');
Route::get('/news/{slug}', [HomeController::class, 'showNews'])->name('news.show');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/subscribe-newsletter', [HomeController::class, 'subscribeNewsletter'])->name('subscribe-newsletter');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Protected)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Career Opportunities Management
    Route::get('/career-opportunities', [AdminController::class, 'careerOpportunitiesIndex'])->name('career-opportunities.index');
    Route::get('/career-opportunities/create', [AdminController::class, 'careerOpportunityCreate'])->name('career-opportunities.create');
    Route::post('/career-opportunities', [AdminController::class, 'careerOpportunityStore'])->name('career-opportunities.store');
    Route::get('/career-opportunities/{id}/edit', [AdminController::class, 'careerOpportunityEdit'])->name('career-opportunities.edit');
    Route::put('/career-opportunities/{id}', [AdminController::class, 'careerOpportunityUpdate'])->name('career-opportunities.update');
    Route::delete('/career-opportunities/{id}', [AdminController::class, 'careerOpportunityDestroy'])->name('career-opportunities.destroy');
    
    // Internship Programs Management
    Route::get('/internship-programs', [AdminController::class, 'internshipProgramsIndex'])->name('internship-programs.index');
    Route::get('/internship-programs/create', [AdminController::class, 'internshipProgramCreate'])->name('internship-programs.create');
    Route::post('/internship-programs', [AdminController::class, 'internshipProgramStore'])->name('internship-programs.store');
    Route::get('/internship-programs/{id}/edit', [AdminController::class, 'internshipProgramEdit'])->name('internship-programs.edit');
    Route::put('/internship-programs/{id}', [AdminController::class, 'internshipProgramUpdate'])->name('internship-programs.update');
    Route::delete('/internship-programs/{id}', [AdminController::class, 'internshipProgramDestroy'])->name('internship-programs.destroy');
    
    // News Management
    Route::get('/news', [AdminController::class, 'newsIndex'])->name('news.index');
    Route::get('/news/create', [AdminController::class, 'newsCreate'])->name('news.create');
    Route::post('/news', [AdminController::class, 'newsStore'])->name('news.store');
    Route::get('/news/{id}/edit', [AdminController::class, 'newsEdit'])->name('news.edit');
    Route::put('/news/{id}', [AdminController::class, 'newsUpdate'])->name('news.update');
    Route::delete('/news/{id}', [AdminController::class, 'newsDestroy'])->name('news.destroy');
    
    // About Page Management
    Route::get('/about', [AdminController::class, 'aboutIndex'])->name('about.index');
    Route::get('/about/create', [AdminController::class, 'aboutCreate'])->name('about.create');
    Route::post('/about', [AdminController::class, 'aboutStore'])->name('about.store');
    Route::get('/about/{id}/edit', [AdminController::class, 'aboutEdit'])->name('about.edit');
    Route::put('/about/{id}', [AdminController::class, 'aboutUpdate'])->name('about.update');
    Route::delete('/about/{id}', [AdminController::class, 'aboutDestroy'])->name('about.destroy');
    Route::post('/about/reorder', [AdminController::class, 'aboutReorder'])->name('about.reorder');
    
    // Contact Information Management
    Route::get('/contact', [AdminController::class, 'contactIndex'])->name('contact.index');
    Route::put('/contact', [AdminController::class, 'contactUpdate'])->name('contact.update');
    
    // Newsletter Subscribers Management
    Route::get('/subscribers', [AdminController::class, 'subscribersIndex'])->name('subscribers.index');
    Route::delete('/subscribers/{id}', [AdminController::class, 'subscriberDestroy'])->name('subscribers.destroy');
    Route::get('/subscribers/export', [AdminController::class, 'subscriberExport'])->name('subscribers.export');
    
    // Site Settings Management
    Route::get('/settings', [AdminController::class, 'settingsIndex'])->name('settings.index');
    Route::put('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');
    
    // Job Applications Management
    Route::get('/job-applications', [AdminController::class, 'jobApplicationsIndex'])->name('job-applications.index');
    Route::get('/job-applications/{id}', [AdminController::class, 'jobApplicationShow'])->name('job-applications.show');
    Route::put('/job-applications/{id}/status', [AdminController::class, 'jobApplicationUpdateStatus'])->name('job-applications.update-status');
    Route::delete('/job-applications/{id}', [AdminController::class, 'jobApplicationDestroy'])->name('job-applications.destroy');
    
    // Internship Registrations Management
    Route::get('/internship-registrations', [AdminController::class, 'internshipRegistrationsIndex'])->name('internship-registrations.index');
    Route::get('/internship-registrations/{id}', [AdminController::class, 'internshipRegistrationShow'])->name('internship-registrations.show');
    Route::put('/internship-registrations/{id}/status', [AdminController::class, 'internshipRegistrationUpdateStatus'])->name('internship-registrations.update-status');
    Route::delete('/internship-registrations/{id}', [AdminController::class, 'internshipRegistrationDestroy'])->name('internship-registrations.destroy');
    
    // Admin Users Management
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'userCreate'])->name('users.create');
    Route::post('/users', [AdminController::class, 'userStore'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'userEdit'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'userUpdate'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'userDestroy'])->name('users.destroy');
});

// API Routes for AJAX calls
Route::middleware('auth')->prefix('api')->name('api.')->group(function () {
    // Get career opportunity details
    Route::get('/career-opportunity/{id}', function($id) {
        $careerOpportunity = CareerOpportunity::findOrFail($id);
        return response()->json($careerOpportunity);
    })->name('career-opportunity.details');
    
    // Get internship program details
    Route::get('/internship-program/{id}', function($id) {
        $internshipProgram = InternshipProgram::findOrFail($id);
        return response()->json($internshipProgram);
    })->name('internship-program.details');
    
    // Get news details
    Route::get('/news/{id}', function($id) {
        $news = News::findOrFail($id);
        return response()->json($news);
    })->name('news.details');
    
    // Get dashboard statistics
    Route::get('/dashboard-stats', function() {
        $stats = [
            'career_opportunities' => CareerOpportunity::count(),
            'active_career_opportunities' => CareerOpportunity::active()->notExpired()->count(),
            'internship_programs' => InternshipProgram::count(),
            'active_internship_programs' => InternshipProgram::active()->notExpired()->count(),
            'news' => News::count(),
            'published_news' => News::published()->count(),
            'subscribers' => NewsletterSubscriber::active()->count(),
            'job_applications' => JobApplication::count(),
            'internship_registrations' => InternshipRegistration::count(),
        ];
        
        return response()->json($stats);
    })->name('dashboard.stats');
});