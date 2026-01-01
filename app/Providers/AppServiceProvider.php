<?php

namespace App\Providers;

use App\Models\Setting;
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
        // Share $setting ke semua view
        View::share('setting', $this->getSetting());
    }

    private function getSetting()
    {
        $setting = Setting::first();

        // Jika belum ada data setting, buat default biar tidak error
        if (!$setting) {
            return (object) [
                'app_name'     => 'SiKas Desa',
                'tagline'      => 'Transparansi Keuangan Desa',
                'village_name' => 'Nama Desa Anda',
                'district'     => 'Kecamatan',
                'phone'        => null,
                'address'      => null,
                'logo'         => null,
            ];
        }

        return $setting;
    }
}
