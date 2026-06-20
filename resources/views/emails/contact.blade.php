<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f8fafc; margin: 0; padding: 40px 20px; color: #1e293b; }
        .card { max-width: 560px; margin: 0 auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .header { background: #0F172A; padding: 32px; text-align: center; }
        .header h1 { color: #6366F1; font-size: 20px; margin: 0; font-family: monospace; letter-spacing: 1px; }
        .body { padding: 32px; }
        .field { margin-bottom: 20px; }
        .label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; font-weight: 600; margin-bottom: 4px; }
        .value { font-size: 15px; color: #1e293b; line-height: 1.6; }
        .message-box { background: #f8fafc; border-left: 3px solid #6366F1; border-radius: 0 8px 8px 0; padding: 16px; margin-top: 6px; }
        .footer { text-align: center; padding: 20px 32px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
<div class="card">
    <div class="header">
        <h1>&lt;/&gt; New Portfolio Message</h1>
    </div>
    <div class="body">
        <div class="field">
            <div class="label">From</div>
            <div class="value">{{ $name }}</div>
        </div>
        <div class="field">
            <div class="label">Email</div>
            <div class="value"><a href="mailto:{{ $email }}" style="color:#6366F1;">{{ $email }}</a></div>
        </div>
        @if(!empty($subject))
        <div class="field">
            <div class="label">Subject</div>
            <div class="value">{{ $subject }}</div>
        </div>
        @endif
        <div class="field">
            <div class="label">Message</div>
            <div class="message-box value">{{ $message }}</div>
        </div>
    </div>
    <div class="footer">
        Sent from your portfolio contact form &mdash; {{ now()->format('M j, Y \a\t g:i A T') }}
    </div>
</div>
</body>
</html>
