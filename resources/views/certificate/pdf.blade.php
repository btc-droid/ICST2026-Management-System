<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; margin: 0; padding: 0; }
        .certificate-container {
            width: 100%;
            height: 100%;
            padding: 50px;
            border: 20px solid #52154E;
            box-sizing: border-box;
            text-align: center;
            background: #FFDFF;
        }
        .header { margin-top: 50px; }
        .title { font-size: 50px; color: #52154E; margin-bottom: 20px; font-weight: bold; }
        .subtitle { font-size: 20px; color: #111334; margin-bottom: 50px; letter-spacing: 2px; }
        .awarded-to { font-size: 18px; font-style: italic; margin-bottom: 20px; }
        .name { font-size: 42px; font-weight: bold; text-decoration: underline; color: #111334; margin-bottom: 10px; }
        .institution { font-size: 20px; margin-bottom: 50px; color: #7BBCFE; }
        .content { font-size: 16px; line-height: 1.6; margin: 0 100px 50px; color: #111334; }
        .footer { margin-top: 100px; display: table; width: 100%; }
        .signature { display: table-cell; width: 50%; text-align: center; }
        .sign-line { width: 200px; border-bottom: 1px solid #000; margin: 0 auto 10px; }
        .sign-name { font-weight: bold; }
        .sign-title { font-size: 12px; }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="header">
            <div class="title">CERTIFICATE</div>
            <div class="subtitle">OF APPRECIATION</div>
        </div>

        <div class="awarded-to">This certificate is proudly awarded to:</div>
        <div class="name">{{ strtoupper($participant->name) }}</div>
        <div class="institution">{{ $participant->institution }}</div>

        <div class="content">
            for their active participation and contribution to the <strong>International Conference on Sustainable Tourism (ICST 2026)</strong> 
            held on April 23, 2026, at Makassar Tourism Polytechnic, South Sulawesi, Indonesia.
        </div>

        <div class="footer">
            <div class="signature">
                <div class="sign-line"></div>
                <div class="sign-name">Dr. Amara Patel</div>
                <div class="sign-title">Conference Chair</div>
            </div>
            <div class="signature">
                <div class="sign-line"></div>
                <div class="sign-name">Widiyanti Putri Wardhana</div>
                <div class="sign-title">Minister of Tourism of Indonesia</div>
            </div>
        </div>

        <div style="margin-top: 50px; font-size: 10px; opacity: 0.5;">
            ID: {{ $participant->participant_id }} | Verification: icst-2026.com/verify/{{ $participant->participant_id }}
        </div>
    </div>
</body>
</html>
