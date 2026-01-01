<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Announcement;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $admin = User::where('role', 'admin')->first();

        Announcement::create([
            'title' => 'Pencairan Dana Desa Tahap I',
            'content' => 'Dana Desa Tahap I telah cair dan digunakan untuk pembangunan infrastruktur desa.',
            'published_at' => now(),
            'user_id' => $admin->id,
        ]);

        Announcement::create([
            'title' => 'Realisasi Anggaran Bulan Ini',
            'content' => 'Realisasi anggaran bulan ini difokuskan pada pembangunan jalan dan saluran air.',
            'published_at' => now(),
            'user_id' => $admin->id,
        ]);
    }
}
