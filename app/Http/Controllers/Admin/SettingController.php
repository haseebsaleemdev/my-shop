<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = StoreSetting::allMap();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = [
            'store_name',
            'store_tagline',
            'currency_symbol',
            'currency_code',
            'currency_decimals',
            'announcement_text',
            'hero_eyebrow',
            'hero_title',
            'hero_subtitle',
            'hero_cta_text',
            'hero_image_url',
            'flash_sale_title',
            'flash_sale_ends_at',
            'free_shipping_threshold',
            'flat_shipping_fee',
            'whatsapp_number',
            'support_email',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                StoreSetting::setValue($key, (string) $request->input($key));
            }
        }

        return back()->with('success', 'Store settings saved! All storefront changes are now live.');
    }
}
