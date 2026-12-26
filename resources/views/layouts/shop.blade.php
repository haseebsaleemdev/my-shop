@php
    use App\Models\StoreSetting;
    $storeName = StoreSetting::getValue('store_name', 'LUNA SHOP');
    $announcement = StoreSetting::getValue('announcement_text', '');
    $whatsapp = StoreSetting::getValue('whatsapp_number', '+92 300 1234567');
    $supportEmail = StoreSetting::getValue('support_email', 'support@myshop.pk');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#FAF8F5">
    <title>@yield('title', $storeName) — {{ $storeName }}</title>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
    @livewireStyles
</head>
<body>
    @if($announcement)
        <div class="announcement-bar">{{ $announcement }}</div>
    @endif

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand-logo">{{ $storeName }}</a>

            <nav class="desktop-nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.index') && !request()->boolean('sale') ? 'active' : '' }}">Shop All</a>
                <a href="{{ route('shop.index', ['sale' => 1]) }}" class="sale-link {{ request()->boolean('sale') ? 'active' : '' }}">Flash Sale</a>
                <a href="{{ route('order.track') }}" class="{{ request()->routeIs('order.track') ? 'active' : '' }}">Track Order</a>
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" style="color:#141414;font-weight:700;">Admin Panel</a>
                    @else
                        <a href="{{ route('account.orders') }}">My Orders</a>
                    @endif
                @endauth
            </nav>

            <div class="header-actions">
                <a href="{{ route('shop.index') }}" class="icon-btn" aria-label="Search">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                </a>
                <a href="{{ route('cart') }}" class="icon-btn" aria-label="Shopping Bag">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 7h12l-1 13H7L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
                    <livewire:cart-badge />
                </a>
                @auth
                    <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('account.orders') }}" class="icon-btn" aria-label="Account">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 14.5-4 16 0"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="icon-btn" aria-label="Sign In">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 14.5-4 16 0"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="container">
            <div class="flash-toast flash-success">
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container">
            <div class="flash-toast flash-error">
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <div class="brand-logo" style="font-size:18px;margin-bottom:8px;">{{ $storeName }}</div>
                <p style="margin:0;">{{ StoreSetting::getValue('store_tagline', 'Modern Essentials & Fashion') }}. Fast nationwide delivery across Pakistan with Cash on Delivery.</p>
            </div>
            <div>
                <h4 class="footer-title">Shop</h4>
                <div class="footer-links">
                    <a href="{{ route('shop.index') }}">All Products</a>
                    <a href="{{ route('shop.index', ['sale' => 1]) }}">Flash Sale & Discounts</a>
                    <a href="{{ route('cart') }}">Shopping Bag</a>
                    <a href="{{ route('order.track') }}">Track Your Order</a>
                </div>
            </div>
            <div>
                <h4 class="footer-title">Support</h4>
                <div class="footer-links">
                    <span>WhatsApp: {{ $whatsapp }}</span>
                    <span>Email: {{ $supportEmail }}</span>
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}">Customer / Admin Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </footer>

    {{-- Mobile App Bottom Navigation (for Mobile & Android/iOS WebView) --}}
    <nav class="mobile-bottom-nav" aria-label="Mobile Navigation">
        <a href="{{ route('home') }}" class="mobile-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
            <span>Home</span>
        </a>
        <a href="{{ route('shop.index') }}" class="mobile-nav-item {{ request()->routeIs('shop.index') && !request()->boolean('sale') ? 'active' : '' }}">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            <span>Shop</span>
        </a>
        <a href="{{ route('shop.index', ['sale' => 1]) }}" class="mobile-nav-item {{ request()->boolean('sale') ? 'active' : '' }}" style="color:#C93B2B;">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z"/><circle cx="7" cy="7" r="1.5"/></svg>
            <span>Sale</span>
        </a>
        <a href="{{ route('cart') }}" class="mobile-nav-item {{ request()->routeIs('cart') ? 'active' : '' }}">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path d="M6 7h12l-1 13H7L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
            <livewire:cart-badge />
            <span>Bag</span>
        </a>
        <a href="{{ auth()->check() ? (auth()->user()->is_admin ? route('admin.dashboard') : route('account.orders')) : route('order.track') }}" class="mobile-nav-item {{ request()->routeIs('order.track') || request()->routeIs('account.*') ? 'active' : '' }}">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 14.5-4 16 0"/></svg>
            <span>{{ auth()->check() ? (auth()->user()->is_admin ? 'Admin' : 'Orders') : 'Track' }}</span>
        </a>
    </nav>

    @livewireScripts
    @stack('scripts')
</body>
</html>
