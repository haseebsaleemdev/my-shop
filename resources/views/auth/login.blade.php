@extends('layouts.shop')
@section('title', 'Sign In')

@section('content')
<div class="container" style="max-width:440px;padding-top:32px;padding-bottom:48px;">
    <div class="card" style="padding:26px 22px;">
        <h1 class="section-title" style="font-size:26px;margin-bottom:6px;">Sign In</h1>
        <p style="color:var(--ink-muted);font-size:13.5px;margin:0 0 18px;">Access your orders or sign in to the Admin Dashboard.</p>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control">
                @error('email')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input id="password" type="password" name="password" required class="form-control">
            </div>
            <label style="display:flex;align-items:center;gap:8px;font-size:13px;margin-bottom:16px;">
                <input type="checkbox" name="remember"> Remember me
            </label>
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>

        <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);font-size:12.5px;color:var(--ink-muted);">
            <div><strong>Demo Admin:</strong> admin@myshop.test / password</div>
            <div><strong>Demo Customer:</strong> customer@myshop.test / password</div>
            <div style="margin-top:10px;">New here? <a href="{{ route('register') }}" style="color:var(--ink);font-weight:700;text-decoration:underline;">Create an account</a></div>
        </div>
    </div>
</div>
@endsection
