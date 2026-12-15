<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\ReportController;

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;

use App\Http\Controllers\Student\ComplaintController as StudentComplaintController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [
    PublicController::class,
    'home'
])->name('home');

Route::get('/about', [
    PublicController::class,
    'about'
])->name('about');

Route::get('/how-it-works', [
    PublicController::class,
    'howItWorks'
])->name('how-it-works');

Route::get('/faq', [
    PublicController::class,
    'faq'
])->name('faq');

Route::get('/contact', [
    PublicController::class,
    'contact'
])->name('contact');

Route::redirect(
    '/login',
    '/student/login'
)->name('login');

/*
|--------------------------------------------------------------------------
| Guest Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/student/login', [
        LoginController::class,
        'showStudentLogin'
    ])->name('student.login');

    Route::post('/student/login', [
        LoginController::class,
        'studentLogin'
    ])->middleware('throttle:30,1,login')
      ->name('student.login.store');

    Route::get('/student/register', [
        RegisterController::class,
        'show'
    ])->name('student.register');

    Route::post('/student/register', [
        RegisterController::class,
        'store'
    ])->middleware('throttle:10,1,register')
      ->name('student.register.store');

    Route::get('/admin/login', [
        LoginController::class,
        'showAdminLogin'
    ])->name('admin.login');

    Route::post('/admin/login', [
        LoginController::class,
        'adminLogin'
    ])->middleware('throttle:30,1,login')
      ->name('admin.login.store');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'active',
    'auth.session',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | General Dashboard Redirect
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function (Request $request) {

        return redirect()->route(
            $request->user()->isAdmin()

                ? 'admin.dashboard'

                : 'student.dashboard'
        );

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profile Management
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::get('/profile/password', [
        ProfileController::class,
        'password'
    ])->name('profile.password');

    Route::patch('/profile/password', [
        ProfileController::class,
        'updatePassword'
    ])->middleware('throttle:10,1,password')
      ->name('profile.password.update');

    /*
    |--------------------------------------------------------------------------
    | Private Attachment Downloads
    |--------------------------------------------------------------------------
    */

    Route::get('/attachments/{attachment}/download', [
        AttachmentController::class,
        'download'
    ])->whereNumber('attachment')
      ->name('attachments.download');

    /*
    |--------------------------------------------------------------------------
    | Student Portal
    |--------------------------------------------------------------------------
    */

    Route::prefix('student')
        ->name('student.')
        ->middleware('role:student')
        ->group(function () {

            Route::get('/dashboard', [
                StudentDashboardController::class,
                'index'
            ])->name('dashboard');

            Route::get('/complaints', [
                StudentComplaintController::class,
                'index'
            ])->name('complaints.index');

            Route::get('/complaints/create', [
                StudentComplaintController::class,
                'create'
            ])->name('complaints.create');

            Route::post('/complaints', [
                StudentComplaintController::class,
                'store'
            ])->middleware('throttle:15,1,complaints')
              ->name('complaints.store');

            Route::get('/complaints/track', [
                StudentComplaintController::class,
                'track'
            ])->name('complaints.track');

            Route::get('/complaints/{complaint}', [
                StudentComplaintController::class,
                'show'
            ])->whereNumber('complaint')
              ->name('complaints.show');

            Route::get('/complaints/{complaint}/edit', [
                StudentComplaintController::class,
                'edit'
            ])->whereNumber('complaint')
              ->name('complaints.edit');

            Route::patch('/complaints/{complaint}', [
                StudentComplaintController::class,
                'update'
            ])->whereNumber('complaint')
              ->name('complaints.update');

            Route::patch('/complaints/{complaint}/withdraw', [
                StudentComplaintController::class,
                'withdraw'
            ])->whereNumber('complaint')
              ->name('complaints.withdraw');
        });

    /*
    |--------------------------------------------------------------------------
    | Administrator Portal
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            /*
             * Administrator Dashboard
             */

            Route::get('/dashboard', [
                AdminDashboardController::class,
                'index'
            ])->name('dashboard');

            /*
             * Complaint Management
             */

            Route::get('/complaints', [
                AdminComplaintController::class,
                'index'
            ])->name('complaints.index');

            Route::get('/complaints/{complaint}', [
                AdminComplaintController::class,
                'show'
            ])->whereNumber('complaint')
              ->name('complaints.show');

            Route::patch('/complaints/{complaint}/status', [
                AdminComplaintController::class,
                'updateStatus'
            ])->whereNumber('complaint')
              ->name('complaints.status');

            Route::post('/complaints/{complaint}/responses', [
                AdminComplaintController::class,
                'respond'
            ])->whereNumber('complaint')
              ->name('complaints.respond');

            /*
             * Category Management
             */

            Route::get('/categories', [
                AdminCategoryController::class,
                'index'
            ])->name('categories.index');

            Route::get('/categories/create', [
                AdminCategoryController::class,
                'create'
            ])->name('categories.create');

            Route::post('/categories', [
                AdminCategoryController::class,
                'store'
            ])->name('categories.store');

            Route::get('/categories/{category}/edit', [
                AdminCategoryController::class,
                'edit'
            ])->whereNumber('category')
              ->name('categories.edit');

            Route::patch('/categories/{category}', [
                AdminCategoryController::class,
                'update'
            ])->whereNumber('category')
              ->name('categories.update');

            Route::patch('/categories/{category}/status', [
                AdminCategoryController::class,
                'updateStatus'
            ])->whereNumber('category')
              ->name('categories.status');

            /*
             * Student Management
             */

            Route::get('/students', [
                AdminStudentController::class,
                'index'
            ])->name('students.index');

            Route::get('/students/{student}', [
                AdminStudentController::class,
                'show'
            ])->whereNumber('student')
              ->name('students.show');

            Route::patch('/students/{student}/status', [
                AdminStudentController::class,
                'updateStatus'
            ])->whereNumber('student')
              ->name('students.status');

            /*
            |--------------------------------------------------------------------------
            | Reports and Analytics — Phase 8
            |--------------------------------------------------------------------------
            */

            Route::get('/reports', [
                ReportController::class,
                'index'
            ])->name('reports.index');

            Route::get('/reports/export', [
                ReportController::class,
                'export'
            ])->middleware('throttle:10,1,reports')
              ->name('reports.export');
        });
});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', [
    LoginController::class,
    'logout'
])->middleware('auth')
  ->name('logout');