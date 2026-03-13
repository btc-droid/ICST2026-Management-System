<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; line-height: 1.6; color: #111334; margin: 0; padding: 0; background-color: #FEFDF8; }
        .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header { background: linear-gradient(135deg, #111334, #52154E); color: #ffffff; padding: 40px 20px; text-align: center; }
        .content { padding: 40px 30px; text-align: center; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .qr-code { margin: 30px auto; padding: 20px; border: 1px solid #eee; border-radius: 8px; display: inline-block; background: #fff; }
        .btn { display: inline-block; padding: 12px 30px; background: #52154E; color: #ffffff; text-decoration: none; border-radius: 100px; font-weight: bold; margin-top: 20px; }
        .details { text-align: left; background: #f9f9f9; padding: 20px; border-radius: 8px; margin-top: 30px; }
        .details-item { margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .label { font-weight: bold; color: #52154E; display: inline-block; width: 120px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0; font-size: 24px;">Registration Confirmed!</h1>
            <p style="margin: 10px 0 0; opacity: 0.8;">ICST 2026 International Conference</p>
        </div>
        <div class="content">
            <h2>Hello, {{ $participant->name }}!</h2>
            <p>Thank you for registering for the International Conference on Sustainable Tourism (ICST 2026). Your seat is confirmed.</p>
            
            <p style="font-weight: bold; margin-top: 30px;">Your QR Code for Check-in:</p>
            <div class="qr-code">
                {!! $qrCode !!}
                <div style="margin-top: 10px; font-weight: bold; letter-spacing: 2px;">{{ $participant->participant_id }}</div>
            </div>

            <div class="details">
                <div class="details-item"><span class="label">Name:</span> {{ $participant->name }}</div>
                <div class="details-item"><span class="label">ID:</span> {{ $participant->participant_id }}</div>
                <div class="details-item"><span class="label">Institution:</span> {{ $participant->institution }}</div>
                <div class="details-item"><span class="label">Date:</span> 23 April 2026</div>
                <div class="details-item"><span class="label">Location:</span> Makassar Tourism Polytechnic</div>
            </div>

            <a href="{{ config('app.url') }}" class="btn">View Event Details</a>
        </div>
        <div class="footer">
            <p>&copy; 2026 International Conference on Sustainable Tourism. All rights reserved.</p>
            <p>Makassar Tourism Polytechnic, South Sulawesi, Indonesia</p>
        </div>
    </div>
</body>
</html>
