@extends('layouts.app')

@section('content')
<nav>
    <div class="nav-logo-container" style="display: flex; align-items: center; gap: 15px;">
        <a href="{{ url('/') }}" style="text-decoration: none; display: flex; align-items: center; gap: 15px;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" style="height: 60px; border-radius: 5px;">
            <div class="nav-logo-text">
              International Conference
              <small>on Sustainable Tourism</small>
            </div>
        </a>
    </div>
</nav>

<section class="section" style="padding-top: 140px; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="hero-bg-circle-1"></div>
    <div class="hero-bg-circle-2"></div>
    
    <div style="width: 100%; max-width: 600px; background: white; padding: 50px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); position: relative; z-index: 1;">
        <div style="text-align: center; margin-bottom: 40px;">
            <div class="section-eyebrow" style="justify-content: center; display: flex;">Registration</div>
            <h2 class="section-title" style="font-size: 32px;">Join <em>ICST 2026</em></h2>
            <p style="opacity: 0.6; font-weight: 300; margin-top: 10px;">Fill in the details below to secure your seat.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; color: var(--navy);">Full Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(17,19,52,0.1); font-family: inherit; font-size: 14px;" placeholder="Enter your full name">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; color: var(--navy);">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(17,19,52,0.1); font-family: inherit; font-size: 14px;" placeholder="name@example.com">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; color: var(--navy);">Phone Number</label>
                <input type="text" name="phone" required style="width: 100%; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(17,19,52,0.1); font-family: inherit; font-size: 14px;" placeholder="e.g., +62 812 3456 7890">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; color: var(--navy);">Institution / Organization</label>
                <input type="text" name="institution" required style="width: 100%; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(17,19,52,0.1); font-family: inherit; font-size: 14px;" placeholder="Your university or company">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 16px;">Complete Registration</button>
        </form>
    </div>
</section>
@endsection
