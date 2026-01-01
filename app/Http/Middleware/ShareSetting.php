<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Setting; // pastikan modelnya Setting
use Illuminate\Support\Facades\View;

class ShareSetting
{
    public function handle(Request $request, Closure $next)
    {
        // Ambil setting pertama (asumsi hanya ada 1 record)
        $setting = Setting::first();

        // Jika tidak ada data setting, buat default agar tidak error
        if (!$setting) {
            $setting = (object) [
                'app_name'     => 'SiKas Desa',
                'tagline'      => 'Transparansi Keuangan Desa',
                'village_name' => 'Nama Desa Anda',
                'district'     => 'Kecamatan',
                'phone'        => null,
                'address'      => null,
                'logo'         => null,
            ];
        }

        // Share ke semua view
        View::share('setting', $setting);

        return $next($request);
    }
}
