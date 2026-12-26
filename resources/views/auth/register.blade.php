@extends('layouts.shop')
@section('title', 'Create Account')

@section('content')
<div class="container" style="max-width:460px;padding-top:32px;padding-bottom:48px;">
    <div class="card" style="padding:26px 22px;">
        <h1 class="section-title" style="font-size:26px;margin-bottom:6px;">Create Account</h1>
        <p style="color:var(--ink-muted);font-size:13.5px;margin:0 0 18px;">Track orders faster and save your shipping info.</p>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required class="form-control">
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control">
                @error('email')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="phone">Mobile Number</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="03XX-XXXXXXX" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input id="password" type="password" name="password" required class="form-control">
                @error('password')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>

        <p style="margin:14px 0 0;font-size:13px;color:var(--ink-muted);text-align:center;">
            Already have an account? <a href="{{ route('login') }}" style="color:var(--ink);font-weight:700;text-decoration:underline;">Sign In</a>
        </p>
    </div>
</div>
@endsection
