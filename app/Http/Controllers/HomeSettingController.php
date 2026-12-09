<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.home', [
            'defaults'       => SiteSetting::HOME_DEFAULTS,
            'limits'         => SiteSetting::HOME_LIMITS,
            'stored'         => SiteSetting::storedHome(),
            'heroOptions'    => SiteSetting::heroBannerOptions(),
            'voucherOptions' => SiteSetting::voucherBannerOptions(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (SiteSetting::HOME_LIMITS as $key => $max) {
            $rules[$key] = ['nullable', 'string', 'max:' . $max];
        }

        $rules['hero_banner_theme'] = [
            'nullable',
            'string',
            Rule::in(array_keys(SiteSetting::heroBannerOptions())),
        ];
        $rules['voucher_banner_theme'] = [
            'nullable',
            'string',
            Rule::in(array_keys(SiteSetting::voucherBannerOptions())),
        ];

        $data = $request->validate($rules);

        foreach (SiteSetting::HOME_DEFAULTS as $key => $default) {
            if (!$request->exists($key)) {
                continue;
            }

            $value = trim((string) ($data[$key] ?? ''));

            // Kosong = kembali ke nilai bawaan
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value === '' ? null : $value]);
        }

        return redirect()->route('admin.settings.home')->with('success', 'Pengaturan banner beranda berhasil disimpan.');
    }
}