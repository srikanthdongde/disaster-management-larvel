<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .card { background: #fff; max-width: 600px; margin: auto; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        .header { background: #dc2626; color: #fff; padding: 24px; text-align: center; }
        .body { padding: 24px; color: #374151; line-height: 1.6; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .badge-critical { background: #fef2f2; color: #dc2626; }
        .badge-high     { background: #fff7ed; color: #ea580c; }
        .badge-medium   { background: #fefce8; color: #ca8a04; }
        .badge-low      { background: #f0fdf4; color: #16a34a; }
        .footer { background: #f9fafb; padding: 16px 24px; font-size: 12px; color: #6b7280; text-align: center; }
    </style>
</head>
<body>
<div class="card">
    <div class="header">
        <h2 style="margin:0">🚨 Emergency Alert</h2>
        <p style="margin:8px 0 0">Disaster Management Awareness Portal</p>
    </div>
    <div class="body">
        <p><strong>Title:</strong> {{ $alert->title }}</p>
        <p><strong>Region:</strong> {{ $alert->region }}</p>
        <p>
            <strong>Severity:</strong>
            <span class="badge badge-{{ $alert->severity }}">{{ strtoupper($alert->severity) }}</span>
        </p>
        <hr style="border:none;border-top:1px solid #e5e7eb;margin:16px 0">
        <p>{{ $alert->message }}</p>
        <p style="margin-top:24px">Stay safe and follow instructions from local authorities.</p>
    </div>
    <div class="footer">
        This is an automated alert from the Disaster Management Portal. Do not reply to this email.
    </div>
</div>
</body>
</html>
