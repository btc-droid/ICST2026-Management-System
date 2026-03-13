@extends('layouts.app')

@section('content')
<nav>
    <div class="nav-logo-container" style="display: flex; align-items: center; gap: 15px;">
        <a href="{{ route('admin.dashboard') }}" style="text-decoration: none; display: flex; align-items: center; gap: 15px;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" style="height: 50px; border-radius: 5px;">
            <div class="nav-logo-text">QR Scanner<small>ICST 2026</small></div>
        </a>
    </div>
</nav>

<section class="section" style="padding-top: 140px; min-height: 100vh; display: flex; flex-direction: column; align-items: center;">
    <div style="text-align: center; margin-bottom: 30px;">
        <div class="section-eyebrow">Attendance Check-in</div>
        <h2 class="section-title" style="font-size: 32px;">Scan Participant <em>QR</em></h2>
    </div>

    <div style="width: 100%; max-width: 500px; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); position: relative; z-index: 1;">
        <div id="reader" style="width: 100%; border: none !important;"></div>
        <div id="result" style="margin-top: 20px; text-align: center; padding: 15px; border-radius: 10px; display: none;"></div>
    </div>

    <a href="{{ route('admin.dashboard') }}" style="margin-top: 30px; color: var(--purple); text-decoration: none; font-size: 14px; font-weight: 500;">← Back to Dashboard</a>
</section>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    function onScanSuccess(decodedText, decodedResult) {
        // Stop scanning
        html5QrcodeScanner.clear();
        
        const resultDiv = document.getElementById('result');
        resultDiv.style.display = 'block';
        resultDiv.style.background = '#f7fafc';
        resultDiv.innerHTML = '<p>Processing: <strong>' + decodedText + '</strong>...</p>';

        fetch('{{ route("admin.attend") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ participant_id: decodedText })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                resultDiv.style.background = '#e6f7ef';
                resultDiv.innerHTML = '<div style="color: #2a6b5a; font-weight: 600;">✓ ' + data.message + '</div>' + 
                                     '<div style="font-size: 18px; margin-top: 5px;">' + data.name + '</div>' +
                                     '<button onclick="location.reload()" class="btn-primary" style="margin-top: 15px; padding: 8px 20px; font-size: 12px;">Scan Next</button>';
            } else {
                resultDiv.style.background = '#fff5f5';
                resultDiv.innerHTML = '<div style="color: #c53030; font-weight: 600;">✗ ' + data.message + '</div>' +
                                     '<button onclick="location.reload()" class="btn-outline" style="margin-top: 15px; padding: 8px 20px; font-size: 12px;">Try Again</button>';
            }
        })
        .catch(error => {
            resultDiv.style.background = '#fff5f5';
            resultDiv.innerHTML = '<div style="color: #c53030; font-weight: 600;">✗ System Error</div>';
        });
    }

    let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
    html5QrcodeScanner.render(onScanSuccess);
</script>
@endpush
@endsection
