@extends('layouts.admin')
@section('title', 'Dynamic Store Settings')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf

    <div class="card">
        <h2 class="card-title" style="margin-bottom:14px;">Brand & Currency (Pakistan PKR)</h2>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Store Name</label>
                <input type="text" name="store_name" value="{{ $settings['store_name'] ?? 'LUNA SHOP' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Tagline</label>
                <input type="text" name="store_tagline" value="{{ $settings['store_tagline'] ?? '' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Currency Symbol</label>
                <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] ?? 'Rs.' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Currency Code</label>
                <input type="text" name="currency_code" value="{{ $settings['currency_code'] ?? 'PKR' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Decimal Places</label>
                <select name="currency_decimals" class="form-control">
                    <option value="0" {{ ($settings['currency_decimals'] ?? '0') === '0' ? 'selected' : '' }}>0 (e.g. Rs. 4,500)</option>
                    <option value="2" {{ ($settings['currency_decimals'] ?? '0') === '2' ? 'selected' : '' }}>2 (e.g. Rs. 4,500.00)</option>
                </select>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title" style="margin-bottom:14px;">Homepage Hero & Announcement Bar</h2>
        <div class="form-group">
            <label class="form-label">Top Announcement Bar</label>
            <input type="text" name="announcement_text" value="{{ $settings['announcement_text'] ?? '' }}" class="form-control">
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Hero Eyebrow</label>
                <input type="text" name="hero_eyebrow" value="{{ $settings['hero_eyebrow'] ?? '' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Hero Title</label>
                <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? '' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Hero CTA Button Text</label>
                <input type="text" name="hero_cta_text" value="{{ $settings['hero_cta_text'] ?? '' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Hero Image URL</label>
                <input type="text" name="hero_image_url" value="{{ $settings['hero_image_url'] ?? '' }}" class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Hero Subtitle</label>
            <textarea name="hero_subtitle" rows="2" class="form-control">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title" style="margin-bottom:14px;">Flash Sale, Delivery & Contact</h2>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Flash Sale Section Title</label>
                <input type="text" name="flash_sale_title" value="{{ $settings['flash_sale_title'] ?? 'Flash Sale Deals' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Flash Sale Countdown End (ISO / Date)</label>
                <input type="text" name="flash_sale_ends_at" value="{{ $settings['flash_sale_ends_at'] ?? '' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Free Delivery Threshold</label>
                <input type="number" name="free_shipping_threshold" value="{{ $settings['free_shipping_threshold'] ?? '5000' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Flat Delivery Fee</label>
                <input type="number" name="flat_shipping_fee" value="{{ $settings['flat_shipping_fee'] ?? '250' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">WhatsApp Number</label>
                <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Support Email</label>
                <input type="email" name="support_email" value="{{ $settings['support_email'] ?? '' }}" class="form-control">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary" style="min-height:44px;padding:0 24px;">Save All Store Settings</button>
</form>
@endsection
