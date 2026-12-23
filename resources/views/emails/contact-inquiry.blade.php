<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Inquiry</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.6; color: #1f2937; max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f3f4f6; }
        .wrapper { background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .header { background: #1e3a8a; color: white; padding: 24px; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 600; }
        .header .badge { display: inline-block; margin-top: 8px; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 500; background: rgba(255,255,255,0.2); }
        .content { padding: 24px; }
        .field { margin-bottom: 16px; }
        .field-label { font-size: 11px; font-weight: 600; text-transform: uppercase; color: #6b7280; letter-spacing: 0.05em; margin-bottom: 4px; }
        .field-value { font-size: 15px; color: #1f2937; word-break: break-word; }
        .field-value a { color: #1e3a8a; text-decoration: none; }
        .message-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 16px; white-space: pre-wrap; font-family: inherit; }
        .footer { margin-top: 24px; padding-top: 16px; border-top: 1px solid #e5e7eb; font-size: 12px; color: #6b7280; }
        .meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px; }
        @media (max-width: 480px) { .meta-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>New Contact Inquiry</h1>
            <span class="badge">{{ $inquiry->type === 'discovery_call' ? 'Discovery Call Request' : 'General Inquiry' }}</span>
        </div>
        <div class="content">
            <div class="meta-grid">
                <div class="field">
                    <div class="field-label">Inquiry ID</div>
                    <div class="field-value">#{{ $inquiry->id }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Type</div>
                    <div class="field-value">{{ $inquiry->type === 'discovery_call' ? 'Discovery Call Request' : 'General Inquiry' }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Locale</div>
                    <div class="field-value">{{ strtoupper($inquiry->locale) }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Submitted</div>
                    <div class="field-value">{{ $inquiry->created_at->format('Y-m-d H:i') }} ({{ config('app.timezone') }})</div>
                </div>
            </div>

            <div class="field">
                <div class="field-label">Name</div>
                <div class="field-value">{{ $inquiry->name }}</div>
            </div>

            <div class="field">
                <div class="field-label">Email</div>
                <div class="field-value"><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></div>
            </div>

            @if($inquiry->phone)
            <div class="field">
                <div class="field-label">Phone</div>
                <div class="field-value"><a href="tel:{{ $inquiry->phone }}">{{ $inquiry->phone }}</a></div>
            </div>
            @endif

            @if($inquiry->company)
            <div class="field">
                <div class="field-label">Company</div>
                <div class="field-value">{{ $inquiry->company }}</div>
            </div>
            @endif

            @if($inquiry->service)
            <div class="field">
                <div class="field-label">Service of Interest</div>
                <div class="field-value">{{ $inquiry->service }}</div>
            </div>
            @endif

            @if($inquiry->preferred_time)
            <div class="field">
                <div class="field-label">Preferred Time</div>
                <div class="field-value">{{ $inquiry->preferred_time->format('Y-m-d H:i') }} ({{ config('app.timezone') }})</div>
            </div>
            @endif

            @if($inquiry->message)
            <div class="field">
                <div class="field-label">Message</div>
                <div class="field-value message-box">{{ $inquiry->message }}</div>
            </div>
            @endif

            <div class="footer">
                This inquiry was submitted through the ZFlow Solutions website contact form.
                <br>Record ID: {{ $inquiry->id }}
            </div>
        </div>
    </div>
</body>
</html>