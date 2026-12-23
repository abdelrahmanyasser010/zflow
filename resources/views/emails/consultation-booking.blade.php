<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Consultation Booking Request</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.6; color: #1f2937; max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f3f4f6; }
        .wrapper { background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .header { background: #1e3a8a; color: white; padding: 24px; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 600; }
        .status-badge { display: inline-block; margin-top: 8px; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; background: #fef3c7; color: #92400e; }
        .content { padding: 24px; }
        .field { margin-bottom: 16px; }
        .field-label { font-size: 11px; font-weight: 600; text-transform: uppercase; color: #6b7280; letter-spacing: 0.05em; margin-bottom: 4px; }
        .field-value { font-size: 15px; color: #1f2937; word-break: break-word; }
        .field-value a { color: #1e3a8a; text-decoration: none; }
        .notes-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 16px; white-space: pre-wrap; font-family: inherit; }
        .schedule-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; padding: 16px; margin-bottom: 16px; }
        .schedule-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #bfdbfe; }
        .schedule-row:last-child { border-bottom: none; }
        .schedule-label { color: #1e40af; font-weight: 500; }
        .schedule-value { color: #1e3a8a; }
        .footer { margin-top: 24px; padding-top: 16px; border-top: 1px solid #e5e7eb; font-size: 12px; color: #6b7280; }
        .meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px; }
        @media (max-width: 480px) { .meta-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>New Consultation Request — {{ $serviceLabel }}</h1>
            <span class="status-badge">PENDING - Awaiting Team Confirmation</span>
        </div>
        <div class="content">
            <div class="meta-grid">
                <div class="field">
                    <div class="field-label">Booking Reference</div>
                    <div class="field-value">#{{ $booking->id }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Status</div>
                    <div class="field-value"><strong>PENDING</strong> - Awaiting Team Confirmation</div>
                </div>
                <div class="field">
                    <div class="field-label">Customer</div>
                    <div class="field-value">{{ $booking->name }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Submitted</div>
                    <div class="field-value">{{ $booking->created_at->format('Y-m-d H:i') }} ({{ config('app.timezone') }})</div>
                </div>
            </div>

            <div class="field">
                <div class="field-label">Service</div>
                <div class="field-value">{{ $serviceLabel }}</div>
            </div>

            <div class="schedule-box">
                <div class="schedule-row">
                    <span class="schedule-label">Requested Date</span>
                    <span class="schedule-value">{{ $booking->booked_date }}</span>
                </div>
                <div class="schedule-row">
                    <span class="schedule-label">Requested Time</span>
                    <span class="schedule-value">{{ $booking->booked_time }}</span>
                </div>
                <div class="schedule-row">
                    <span class="schedule-label">Timezone</span>
                    <span class="schedule-value">{{ config('app.timezone') }}</span>
                </div>
                @if($booking->duration_minutes)
                <div class="schedule-row">
                    <span class="schedule-label">Duration</span>
                    <span class="schedule-value">{{ $booking->duration_minutes }} minutes</span>
                </div>
                @endif
            </div>

            <div class="field">
                <div class="field-label">Name</div>
                <div class="field-value">{{ $booking->name }}</div>
            </div>

            <div class="field">
                <div class="field-label">Email</div>
                <div class="field-value"><a href="mailto:{{ $booking->email }}">{{ $booking->email }}</a></div>
            </div>

            @if($booking->phone)
            <div class="field">
                <div class="field-label">Phone</div>
                <div class="field-value"><a href="tel:{{ $booking->phone }}">{{ $booking->phone }}</a></div>
            </div>
            @endif

            @if($booking->company)
            <div class="field">
                <div class="field-label">Company</div>
                <div class="field-value">{{ $booking->company }}</div>
            </div>
            @endif

            @if($booking->employees)
            <div class="field">
                <div class="field-label">Company Size</div>
                <div class="field-value">{{ $booking->employees }}</div>
            </div>
            @endif

            @if($booking->notes)
            <div class="field">
                <div class="field-label">Notes</div>
                <div class="field-value notes-box">{{ $booking->notes }}</div>
            </div>
            @endif

            <div class="footer">
                <strong>Important:</strong> This is a scheduling REQUEST only. No calendar appointment has been confirmed.
                The team must reach out to confirm the exact time with the customer.
                <br><br>Record ID: {{ $booking->id }}
            </div>
        </div>
    </div>
</body>
</html>
