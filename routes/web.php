<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VacancyController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\VacancyController as AdminVacancyController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AgricultureController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeProfileController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =====================
// PUBLIC ROUTES
// =====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/search', [HomeController::class, 'search'])->name('search');

// =====================
// VACANCIES (Public)
// =====================
Route::get('/vacancies', [VacancyController::class, 'index'])->name('vacancies.index');
Route::get('/vacancies/{slug}', [VacancyController::class, 'show'])->name('vacancies.show');

// =====================
// NEWS (Public)
// =====================
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

// =====================
// AUTHENTICATION
// =====================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegistrationController::class, 'create'])->name('register');
Route::post('/register', [RegistrationController::class, 'store']);

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

// =====================
// ADMIN DASHBOARD
// =====================
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

// =====================
// ADMIN - EMPLOYEE MANAGEMENT
// =====================
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Employees
    Route::resource('employees', EmployeeController::class);
    Route::get('/employees/{employee}/generate-id', [EmployeeController::class, 'generateId'])->name('employees.generate-id');
    Route::get('/employees/statistics', [EmployeeController::class, 'statistics'])->name('employees.statistics');
    Route::get('/employees/departments', [EmployeeController::class, 'departments'])->name('employees.departments');
    Route::post('/employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])->name('employees.toggle-status');
    
    // Admin Vacancies
    Route::resource('vacancies', AdminVacancyController::class);
    Route::get('/vacancies/published', [AdminVacancyController::class, 'published'])->name('vacancies.published');
    Route::get('/vacancies/drafts', [AdminVacancyController::class, 'drafts'])->name('vacancies.drafts');
    Route::get('/vacancies/expired', [AdminVacancyController::class, 'expired'])->name('vacancies.expired');
    Route::post('/vacancies/{vacancy}/publish', [AdminVacancyController::class, 'publish'])->name('vacancies.publish');
    
    // // Bill Announcements
    // Route::resource('bills', BillController::class);
    // Route::get('/bills/public-notices', [BillController::class, 'publicNotices'])->name('bills.public-notices');
    // Route::get('/bills/invoices', [BillController::class, 'invoices'])->name('bills.invoices');
    // Route::post('/bills/{bill}/publish', [BillController::class, 'publish'])->name('bills.publish');
    
    // Admin News
    Route::resource('news', NewsController::class);
    Route::get('/news/categories', [NewsController::class, 'categories'])->name('news.categories');
    Route::get('/news/advisories', [NewsController::class, 'advisories'])->name('news.advisories');
    Route::get('/news/press-releases', [NewsController::class, 'pressReleases'])->name('news.press-releases');
    Route::post('/news/{news}/schedule', [NewsController::class, 'schedulePublish'])->name('news.schedule');
    
    // Agriculture Content
    Route::prefix('agriculture')->name('agriculture.')->group(function () {
        Route::get('/market-prices', [AgricultureController::class, 'marketPrices'])->name('market-prices');
        Route::get('/extension-services', [AgricultureController::class, 'extensionServices'])->name('extension-services');
        Route::get('/seasonal-advisories', [AgricultureController::class, 'seasonalAdvisories'])->name('seasonal-advisories');
        Route::get('/training-events', [AgricultureController::class, 'trainingEvents'])->name('training-events');
        Route::get('/farmer-forms', [AgricultureController::class, 'farmerForms'])->name('farmer-forms');
        Route::get('/downloads', [AgricultureController::class, 'downloads'])->name('downloads');
        
        // Store methods
        Route::post('/market-prices', [AgricultureController::class, 'storeMarketPrice'])->name('market-prices.store');
        Route::post('/extension-services', [AgricultureController::class, 'storeExtensionService'])->name('extension-services.store');
        Route::post('/seasonal-advisories', [AgricultureController::class, 'storeSeasonalAdvisory'])->name('seasonal-advisories.store');
        Route::post('/training-events', [AgricultureController::class, 'storeTrainingEvent'])->name('training-events.store');
        Route::post('/farmer-forms', [AgricultureController::class, 'storeFarmerForm'])->name('farmer-forms.store');
        Route::post('/downloads', [AgricultureController::class, 'storeResource'])->name('downloads.store');
        
        // Delete methods
        Route::delete('/market-prices/{id}', [AgricultureController::class, 'deleteMarketPrice'])->name('market-prices.destroy');
        Route::delete('/extension-services/{id}', [AgricultureController::class, 'deleteExtensionService'])->name('extension-services.destroy');
        Route::delete('/seasonal-advisories/{id}', [AgricultureController::class, 'deleteSeasonalAdvisory'])->name('seasonal-advisories.destroy');
        Route::delete('/training-events/{id}', [AgricultureController::class, 'deleteTrainingEvent'])->name('training-events.destroy');
        Route::delete('/farmer-forms/{id}', [AgricultureController::class, 'deleteFarmerForm'])->name('farmer-forms.destroy');
        Route::delete('/downloads/{id}', [AgricultureController::class, 'deleteResource'])->name('downloads.destroy');
    });
    
    // Media Manager
    Route::prefix('media')->name('media.')->group(function () {
        Route::get('/', [MediaController::class, 'index'])->name('index');
        Route::get('/upload', [MediaController::class, 'uploadForm'])->name('upload');
        Route::post('/upload', [MediaController::class, 'upload'])->name('store');
        Route::get('/images', [MediaController::class, 'images'])->name('images');
        Route::get('/documents', [MediaController::class, 'documents'])->name('documents');
        Route::delete('/{media}', [MediaController::class, 'destroy'])->name('destroy');
        Route::post('/folder/create', [MediaController::class, 'createFolder'])->name('create-folder');
    });
    
    // Admin Users
    // Route::resource('users', UserController::class);
    // not user resourse
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    
    // Roles
    Route::resource('roles', RoleController::class);
    
    // Activity Logs
    Route::prefix('logs')->name('logs.')->group(function () {
        Route::get('/', [ActivityLogController::class, 'index'])->name('index');
        Route::get('/user-activities', [ActivityLogController::class, 'userActivities'])->name('user-activities');
        Route::get('/content-changes', [ActivityLogController::class, 'contentChanges'])->name('content-changes');
        Route::get('/export', [ActivityLogController::class, 'export'])->name('export');
    });
    
    // Reports & Analytics
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
        Route::get('/content-views', [ReportController::class, 'contentViews'])->name('content-views');
        Route::get('/downloads', [ReportController::class, 'downloads'])->name('downloads');
        Route::get('/application-clicks', [ReportController::class, 'applicationClicks'])->name('application-clicks');
        Route::get('/employee-statistics', [ReportController::class, 'employeeStatistics'])->name('employee-statistics');
        Route::get('/export/employees', [ReportController::class, 'exportEmployees'])->name('export.employees');
    });
    
    // System Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/general', [SettingController::class, 'general'])->name('general');
        Route::post('/general', [SettingController::class, 'updateGeneral'])->name('general.update');
        Route::get('/languages', [SettingController::class, 'languages'])->name('languages');
        Route::post('/languages', [SettingController::class, 'updateLanguages'])->name('languages.update');
        Route::get('/backup', [SettingController::class, 'backup'])->name('backup');
        Route::post('/backup/create', [SettingController::class, 'createBackup'])->name('backup.create');
        Route::get('/security', [SettingController::class, 'security'])->name('security');
        Route::post('/security', [SettingController::class, 'updateSecurity'])->name('security.update');
        Route::get('/seo', [SettingController::class, 'seo'])->name('seo');
        Route::post('/seo', [SettingController::class, 'updateSeo'])->name('seo.update');
    });
    
    // Admin Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
        Route::post('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
        Route::post('/update-avatar', [ProfileController::class, 'updateAvatar'])->name('update-avatar');
    });
});

// =====================
// EMPLOYEE PORTAL (View Only)
// =====================
Route::prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeProfileController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [EmployeeProfileController::class, 'viewProfile'])->name('profile.view');
    Route::get('/profile/edit', [EmployeeProfileController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [EmployeeProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/change-password', [EmployeeProfileController::class, 'changePassword'])->name('profile.change-password');
    Route::get('/profile/id-card', [EmployeeProfileController::class, 'viewIdCard'])->name('profile.id-card');
    
    Route::get('/vacancies', [EmployeeProfileController::class, 'vacancies'])->name('vacancies');
    Route::get('/vacancies/{vacancy}', [EmployeeProfileController::class, 'vacancyDetail'])->name('vacancies.show');
    
    Route::get('/news', [EmployeeProfileController::class, 'news'])->name('news');
    Route::get('/news/{news}', [EmployeeProfileController::class, 'newsDetail'])->name('news.show');
    
    Route::get('/bills', [EmployeeProfileController::class, 'bills'])->name('bills');
    Route::get('/bills/{bill}', [EmployeeProfileController::class, 'billDetail'])->name('bills.show');
    
    Route::get('/downloads', [EmployeeProfileController::class, 'downloads'])->name('downloads');
    Route::get('/market-prices', [EmployeeProfileController::class, 'marketPrices'])->name('market-prices');
    Route::get('/extension-services', [EmployeeController::class, 'extensionServices'])->name('extension-services');
    Route::get('/training-events', [EmployeeProfileController::class, 'trainingEvents'])->name('training-events');
    Route::get('/seasonal-advisories', [EmployeeProfileController::class, 'seasonalAdvisories'])->name('seasonal-advisories');
});

// =====================
// 404 FALLBACK
// =====================
Route::fallback(function () {
    return view('errors.404');
});