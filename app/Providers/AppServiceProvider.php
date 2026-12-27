<?php

namespace App\Providers;

use App\Models\CampusProfile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');

        View::composer(['layouts.public', 'layouts.auth'], function ($view): void {
            $view->with('campusProfile', CampusProfile::query()->first() ?? new CampusProfile([
                'director_name' => 'Dr. Hj. Ratna Kusumawardani, S.SiT., M.Keb.',
                'director_role' => 'Direktur Akademi Kebidanan Bunda Cendekia',
                'address' => 'Jl. Pendidikan Kesehatan No. 45, Sleman, Daerah Istimewa Yogyakarta 55281',
                'phone' => '(0274) 558-2190',
                'email' => 'info@bundacendekia.ac.id',
                'office_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            ]));
        });

        View::composer('layouts.admin', function ($view): void {
            $view->with('adminServiceCount', \App\Models\CommunityService::query()->count());
        });
    }
}
