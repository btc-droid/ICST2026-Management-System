@extends('layouts.app')

@section('content')
<nav>
    <div class="nav-logo-container" style="display: flex; align-items: center; gap: 15px;">
        <a href="{{ url('/') }}" style="text-decoration: none; display: flex; align-items: center; gap: 15px;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" style="height: 50px; border-radius: 5px;">
            <div class="nav-logo-text">Admin Dashboard<small>ICST 2026</small></div>
        </a>
    </div>
    <ul class="nav-links">
        <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li><a href="{{ route('admin.scan') }}" class="nav-cta">Open Scanner</a></li>
    </ul>
</nav>

<section class="section" style="padding-top: 140px; min-height: 100vh;">
    <div class="section-header">
        <div>
            <div class="section-eyebrow">Event Management</div>
            <h2 class="section-title">Participant <em>List</em></h2>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 24px; font-weight: bold; color: var(--purple);">{{ $participants->count() }}</div>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.5;">Total Registered</div>
        </div>
    </div>

    <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <thead style="background: var(--navy); color: white;">
                <tr>
                    <th style="padding: 15px 20px; text-align: left;">ID</th>
                    <th style="padding: 15px 20px; text-align: left;">Name</th>
                    <th style="padding: 15px 20px; text-align: left;">Institution</th>
                    <th style="padding: 15px 20px; text-align: left;">Status</th>
                    <th style="padding: 15px 20px; text-align: left;">Registered At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($participants as $p)
                <tr style="border-bottom: 1px solid rgba(0,0,0,0.05);">
                    <td style="padding: 15px 20px; font-weight: 500;">{{ $p->participant_id }}</td>
                    <td style="padding: 15px 20px;">
                        <div style="font-weight: 500;">{{ $p->name }}</div>
                        <div style="font-size: 12px; opacity: 0.5;">{{ $p->email }}</div>
                    </td>
                    <td style="padding: 15px 20px;">{{ $p->institution }}</td>
                    <td style="padding: 15px 20px;">
                        @if($p->is_attended)
                            <span style="background: #e6f7ef; color: #2a6b5a; padding: 4px 12px; border-radius: 100px; font-size: 11px; font-weight: 600;">PRESENT</span>
                        @else
                            <span style="background: #fff5f5; color: #c53030; padding: 4px 12px; border-radius: 100px; font-size: 11px; font-weight: 600;">PENDING</span>
                        @endif
                    </td>
                    <td style="padding: 15px 20px; opacity: 0.5;">{{ $p->created_at->format('d M Y, H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
