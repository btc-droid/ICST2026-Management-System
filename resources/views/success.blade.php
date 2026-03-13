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
    
    <div style="width: 100%; max-width: 500px; background: white; padding: 50px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); position: relative; z-index: 1; text-align: center;">
        <div style="width: 80px; height: 80px; background: #e6f7ef; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2a6b5a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </div>
        
        <h2 class="section-title" style="font-size: 28px; margin-bottom: 10px;">Registration <em>Success</em>!</h2>
        <p style="opacity: 0.6; font-weight: 300; margin-bottom: 30px;">Thank you for registering, {{ $participant->name }}. Your seat is confirmed.</p>

        <div style="background: var(--white-clean); padding: 30px; border-radius: 15px; margin-bottom: 30px; border: 1px solid rgba(17,19,52,0.05);">
            <div style="margin-bottom: 20px;">
                {!! QrCode::size(200)->generate($participant->participant_id) !!}
            </div>
            <p style="font-weight: 600; color: var(--navy); letter-spacing: 2px;">{{ $participant->participant_id }}</p>
            <p style="font-size: 12px; opacity: 0.5; margin-top: 5px; margin-bottom: 20px;">Show this QR code at the registration desk.</p>
            
            <a href="{{ route('register.download_qr', $participant->id) }}" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 10px 20px; font-size: 13px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Download QR Code
            </a>
        </div>

        <a href="{{ url('/') }}" class="btn-outline" style="display: inline-block; text-decoration: none;">Back to Home</a>
    </div>
</section>
@endsection
