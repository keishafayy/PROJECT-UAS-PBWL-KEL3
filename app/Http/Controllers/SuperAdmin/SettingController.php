<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\UpdateBusinessSettingRequest;
use App\Models\BusinessSetting;
use App\Services\ActivityLogger;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function edit(): Response
    {
        return Inertia::render('SuperAdmin/Settings/Edit', [
            'setting' => BusinessSetting::current(),
        ]);
    }

    public function update(UpdateBusinessSettingRequest $request)
    {
        $setting = BusinessSetting::first();
        if ($setting) {
            $setting->update($request->validated());
        } else {
            $setting = BusinessSetting::create($request->validated());
        }

        ActivityLogger::log(
            $request->user(),
            'settings_updated',
            'Superadmin memperbarui pengaturan usaha.',
            $setting
        );

        return back()->with('success', 'Pengaturan usaha berhasil diperbarui.');
    }
}
