<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    public function edit()
    {
        // Ambil satu data setting saja
        $setting = Setting::first();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first();

        $validated = $request->validate([
            'app_name'      => 'required|string|max:100',
            'tagline'       => 'nullable|string|max:255',
            'village_name'  => 'required|string|max:150',
            'district'      => 'nullable|string|max:150',
            'address'       => 'nullable|string|max:255',
            'phone'         => 'nullable|string|max:30',
            'logo'          => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        // Upload logo jika ada
        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }

            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $setting->update($validated);

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan berhasil diperbarui');
    }
}
