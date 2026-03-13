@extends('layouts.app')

@section('content')
<nav>
    <div class="nav-logo-container" style="display: flex; align-items: center; gap: 15px;">
        <a href="{{ url('/') }}" style="text-decoration: none; display: flex; align-items: center; gap: 15px;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" style="height: 60px; border-radius: 5px;">
            <div class="nav-logo-text">Certificates<small>ICST 2026</small></div>
        </a>
    </div>
</nav>

<section class="section" style="padding-top: 140px; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="hero-bg-circle-1"></div>
    <div class="hero-bg-circle-2"></div>
    
    <div style="width: 100%; max-width: 600px; background: white; padding: 50px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); position: relative; z-index: 1;">
        <div style="text-align: center; margin-bottom: 40px;">
            <div class="section-eyebrow" style="justify-content: center; display: flex;">E-Certificate</div>
            <h2 class="section-title" style="font-size: 32px;">Download Your <em>Certificate</em></h2>
            <p style="opacity: 0.6; font-weight: 300; margin-top: 10px;">Enter your Email or Participant ID to retrieve your certificate.</p>
        </div>

        <form action="{{ route('certificate.search') }}" method="GET">
            <div style="display: flex; gap: 10px; margin-bottom: 30px;">
                <input type="text" name="query" required style="flex: 1; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(17,19,52,0.1); font-family: inherit; font-size: 14px;" placeholder="Email or ICST26-XXX">
                <button type="submit" class="btn-primary" style="padding: 12px 30px;">Search</button>
            </div>
        </form>

        @if(isset($participant))
            <div style="background: var(--white-clean); padding: 30px; border-radius: 15px; text-align: center; border: 1px solid rgba(17,19,52,0.05);">
                <h3 style="font-size: 20px; color: var(--navy); margin-bottom: 5px;">{{ $participant->name }}</h3>
                <p style="font-size: 14px; opacity: 0.6; margin-bottom: 20px;">{{ $participant->institution }}</p>
                
                @if($participant->is_attended)
                    <div style="background: #e6f7ef; color: #2a6b5a; padding: 10px; border-radius: 10px; font-size: 13px; font-weight: 600; margin-bottom: 20px;">
                        ✓ Verified Attendance
                    </div>
                    <a href="{{ route('certificate.download', $participant->id) }}" class="btn-primary" style="display: inline-block; text-decoration: none; background: var(--purple);">Download PDF Certificate</a>
                @else
                    <div style="background: #fff5f5; color: #c53030; padding: 10px; border-radius: 10px; font-size: 13px; font-weight: 600;">
                        ⚠ Attendance not recorded yet.
                    </div>
                @endif
            </div>
        @elseif(request()->has('query'))
            <p style="text-align: center; color: #c53030; font-size: 14px;">No participant found with that ID or email.</p>
        @endif
    </div>
</section>
@endsection
