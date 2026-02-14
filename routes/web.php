<?php

use Illuminate\Support\Facades\Route;

// Home
Route::get('/', \App\Livewire\HomePage::class)->name('home');

// Courses
Route::get('/courses', \App\Livewire\CoursesPage::class)->name('courses.index');
Route::get('/courses/{slug}', \App\Livewire\CourseDetailPage::class)->name('courses.show');

// Membership - Disabled (Missing File)
// Route::get('/membership', \App\Livewire\MembershipPage::class)->name('membership');

// Blog
Route::get('/blog', \App\Livewire\BlogPage::class)->name('blog.index');
Route::get('/blog/{slug}', \App\Livewire\BlogDetailPage::class)->name('blog.show');

// Auth Routes - Disabled (Missing Controllers/Views)
// Route::get('/auth/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
// Route::post('/auth/login', [\App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
// Route::post('/auth/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
// Route::get('/auth/register', \App\Livewire\Auth\RegisterPage::class)->name('register');

// Dashboard - Disabled (Missing Files)
// Route::get('/dashboard', \App\Livewire\DashboardPage::class)->name('dashboard');
// Route::get('/dashboard/orders', \App\Livewire\Dashboard\OrdersPage::class)->name('dashboard.orders');
// Route::get('/dashboard/profile', \App\Livewire\Dashboard\ProfilePage::class)->name('dashboard.profile');

// Logout route - Disabled
// Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Admin Routes (Middleware removed for testing)
Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return redirect('/admin/courses');
    })->name('admin.dashboard');
    Route::get('/courses', \App\Livewire\Admin\CoursesPage::class)->name('admin.courses');
    Route::get('/blog', \App\Livewire\Admin\ArticlesPage::class)->name('admin.articles');
    Route::get('/users', \App\Livewire\Admin\UsersPage::class)->name('admin.users');
    Route::get('/orders', \App\Livewire\Admin\OrdersPage::class)->name('admin.orders');
});

Route::get('/test', function () { return view('test'); });
