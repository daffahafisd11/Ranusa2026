<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = [
            'site_name' => SiteSetting::getValue('site_name', 'RANUSA'),
            'site_tagline' => SiteSetting::getValue('site_tagline', 'Jelajahi Ragam Potensi Lokal & Warisan Nusantara'),
            'hero_title' => SiteSetting::getValue('hero_title', 'Menemukan Jiwa Nusantara dalam Setiap Karya Lokal'),
            'hero_subtitle' => SiteSetting::getValue('hero_subtitle', 'Kurasi terpercaya UMKM daerah, kuliner tradisional, destinasi wisata, dan hidden gems Indonesia.'),
            'contact_email' => SiteSetting::getValue('contact_email', 'halo@ranusa.id'),
            'contact_whatsapp' => SiteSetting::getValue('contact_whatsapp', '6289504005464'),
        ];

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'site_tagline' => ['required', 'string', 'max:180'],
            'hero_title' => ['required', 'string', 'max:180'],
            'hero_subtitle' => ['required', 'string', 'max:500'],
            'contact_email' => ['required', 'email', 'max:120'],
            'contact_whatsapp' => ['required', 'string', 'max:30'],
        ]);

        $wa = preg_replace('/\D+/', '', $validated['contact_whatsapp']);
        if ($wa !== '' && str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }
        $validated['contact_whatsapp'] = $wa !== '' ? $wa : $validated['contact_whatsapp'];

        foreach ($validated as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        return back()->with('success', 'Pengaturan website dan konten homepage berhasil disimpan.');
    }
}
