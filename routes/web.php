<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CampusProfileController;
use App\Http\Controllers\Admin\CommunityServiceController as AdminCommunityServiceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\StudyProgramCourseController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ReverseGeocodeController;
use App\Http\Controllers\Site\AnnouncementController as PublicAnnouncementController;
use App\Http\Controllers\Site\CommunityServiceController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\NewsController as PublicNewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/lokasi/alamat', ReverseGeocodeController::class)
    ->middleware('throttle:60,1')
    ->name('location.reverse-geocode');

Route::get('/pengabdian', [CommunityServiceController::class, 'index'])->name('community-services.index');
Route::get('/pengabdian/{slug}', [CommunityServiceController::class, 'show'])->name('community-services.show');

Route::get('/berita', [PublicNewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [PublicNewsController::class, 'show'])->name('news.show');
Route::get('/pengumuman', [PublicAnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicAnnouncementController::class, 'show'])->name('announcements.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('community-services', AdminCommunityServiceController::class)
            ->except(['show'])
            ->parameters(['community-services' => 'communityService']);

        Route::get('news', [NewsController::class, 'index'])->name('news.index');
        Route::get('news/create', [NewsController::class, 'create'])->name('news.create');
        Route::post('news', [NewsController::class, 'store'])->name('news.store');
        Route::get('news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
        Route::put('news/{news}', [NewsController::class, 'update'])->name('news.update');
        Route::delete('news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');

        Route::resource('announcements', AnnouncementController::class)->except(['index', 'show']);

        Route::middleware('role:admin')->group(function (): void {
            Route::resource('study-programs', StudyProgramController::class)
                ->except(['show'])
                ->parameters(['study-programs' => 'studyProgram']);

            Route::post('study-programs/{studyProgram}/courses', [StudyProgramCourseController::class, 'store'])
                ->name('study-programs.courses.store');
            Route::put('study-programs/{studyProgram}/courses/{course}', [StudyProgramCourseController::class, 'update'])
                ->name('study-programs.courses.update');
            Route::delete('study-programs/{studyProgram}/courses/{course}', [StudyProgramCourseController::class, 'destroy'])
                ->name('study-programs.courses.destroy');

            Route::resource('facilities', FacilityController::class)
                ->except(['show'])
                ->parameters(['facilities' => 'facility']);

            Route::get('campus-profile/edit', [CampusProfileController::class, 'edit'])->name('campus-profile.edit');
            Route::put('campus-profile', [CampusProfileController::class, 'update'])->name('campus-profile.update');

            Route::resource('users', UserController::class)
                ->except(['show'])
                ->parameters(['users' => 'user']);
        });
    });
