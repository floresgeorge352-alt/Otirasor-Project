<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'resort_name'            => Setting::get('resort_name', 'Otirasor Beach and Resort'),
            'resort_tagline'         => Setting::get('resort_tagline', 'Administration Portal'),
            'resort_headline'        => Setting::get('resort_headline', 'Where Waves Meet Paradise'),
            'resort_description'     => Setting::get('resort_description', 'Experience the ultimate beachfront getaway. Unwind, relax, and create unforgettable memories at Otirasor Beach and Resort.'),
            'resort_about_story'     => Setting::get('resort_about_story', 'Otirasor Beach and Resort is a premier beachfront sanctuary that provides comfortable accommodations and leisure facilities for guests, families, friends, and corporate visitors. The resort has been operating for nine successful years, offering fully-furnished rooms, cozy cottages, spacious function halls, a crystal-clear swimming pool, and relaxing beach facilities.'),
            'resort_phone'           => Setting::get('resort_phone', '09971154140'),
            'resort_phone_secondary' => Setting::get('resort_phone_secondary', '09089765318'),
            'resort_email'           => Setting::get('resort_email', 'info@otirasorbeach.com'),
            'resort_address'         => Setting::get('resort_address', 'Brgy. Talaban, Negros Occidental, Philippines'),
            'resort_logo'            => Setting::get('resort_logo', null),
            'resort_hero_bg'         => Setting::get('resort_hero_bg', null),
            'resort_auth_bg'         => Setting::get('resort_auth_bg', null),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'resort_name'            => 'nullable|string|max:255',
            'resort_tagline'         => 'nullable|string|max:255',
            'resort_headline'        => 'nullable|string|max:255',
            'resort_description'     => 'nullable|string|max:1000',
            'resort_about_story'     => 'nullable|string|max:2000',
            'resort_phone'           => 'nullable|string|max:50',
            'resort_phone_secondary' => 'nullable|string|max:50',
            'resort_email'           => 'nullable|email|max:255',
            'resort_address'         => 'nullable|string|max:500',
            'resort_logo'            => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:10240',
            'resort_hero_bg'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:15360',
            'resort_auth_bg'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:15360',
        ]);

        if ($request->has('resort_name')) {
            Setting::set('resort_name', $request->resort_name);
        }
        if ($request->has('resort_tagline')) {
            Setting::set('resort_tagline', $request->resort_tagline);
        }
        if ($request->has('resort_headline')) {
            Setting::set('resort_headline', $request->resort_headline);
        }
        if ($request->has('resort_description')) {
            Setting::set('resort_description', $request->resort_description);
        }
        if ($request->has('resort_about_story')) {
            Setting::set('resort_about_story', $request->resort_about_story);
        }
        if ($request->has('resort_phone')) {
            Setting::set('resort_phone', $request->resort_phone);
        }
        if ($request->has('resort_phone_secondary')) {
            Setting::set('resort_phone_secondary', $request->resort_phone_secondary);
        }
        if ($request->has('resort_email')) {
            Setting::set('resort_email', $request->resort_email);
        }
        if ($request->has('resort_address')) {
            Setting::set('resort_address', $request->resort_address);
        }

        if ($request->hasFile('resort_logo')) {
            $oldLogo = Setting::get('resort_logo');

            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $newLogoPath = $request->file('resort_logo')->store('settings', 'public');
            Setting::set('resort_logo', $newLogoPath);
        }

        if ($request->hasFile('resort_hero_bg')) {
            $oldBg = Setting::get('resort_hero_bg');

            if ($oldBg && Storage::disk('public')->exists($oldBg)) {
                Storage::disk('public')->delete($oldBg);
            }

            $newBgPath = $request->file('resort_hero_bg')->store('settings', 'public');
            Setting::set('resort_hero_bg', $newBgPath);
        }

        if ($request->hasFile('resort_auth_bg')) {
            $oldAuthBg = Setting::get('resort_auth_bg');

            if ($oldAuthBg && Storage::disk('public')->exists($oldAuthBg)) {
                Storage::disk('public')->delete($oldAuthBg);
            }

            $newAuthBgPath = $request->file('resort_auth_bg')->store('settings', 'public');
            Setting::set('resort_auth_bg', $newAuthBgPath);
        }

        $section = $request->input('section_name', 'Settings');

        return back()->with('success', "{$section} updated successfully.");
    }
}