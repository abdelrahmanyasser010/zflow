<!doctype html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $locale === 'ar' ? 'تم استلام طلبك' : 'Consultation request received' }}</title></head>
<body style="margin:0;background:#f3f6fa;color:#162033;font-family:Arial,Helvetica,sans-serif;direction:{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 12px;background:#f3f6fa"><tr><td align="center">
<table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;background:#fff;border-radius:16px;overflow:hidden">
<tr><td style="padding:28px 32px;background:#10243a;text-align:center"><img src="{{ asset('images/brand/zflow-light.webp') }}" width="156" alt="ZFlow Solutions" style="display:inline-block;border:0"></td></tr>
<tr><td style="padding:32px"><h1 style="margin:0 0 12px;color:#10243a;font-size:25px">{{ $locale === 'ar' ? 'مرحباً، '.$firstName : 'Hello, '.$firstName }}</h1>
<p style="margin:0 0 20px;line-height:1.7">{{ $locale === 'ar' ? 'شكراً لثقتك بنا. استلمنا طلب الاستشارة وسيتواصل معك فريقنا عبر البريد الإلكتروني لتأكيد الموعد.' : 'Thank you for reaching out. We have received your consultation request, and our team will contact you by email to confirm the appointment.' }}</p>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #e3e8ef;border-radius:10px"><tr><td style="padding:18px;line-height:1.9">
<strong>{{ $locale === 'ar' ? 'المرجع' : 'Booking reference' }}:</strong> #{{ $booking->id }}<br>
<strong>{{ $locale === 'ar' ? 'الخدمة' : 'Service' }}:</strong> {{ $serviceLabel }}<br>
<strong>{{ $locale === 'ar' ? 'التاريخ' : 'Requested date' }}:</strong> {{ $booking->booked_date }}<br>
<strong>{{ $locale === 'ar' ? 'الوقت' : 'Requested time' }}:</strong> {{ $booking->booked_time }} ({{ config('app.timezone') }})<br>
<strong>{{ $locale === 'ar' ? 'الحالة' : 'Status' }}:</strong> {{ $locale === 'ar' ? 'بانتظار التأكيد' : 'Pending confirmation' }}
</td></tr></table>
<p style="margin:24px 0 8px;line-height:1.6">{{ $locale === 'ar' ? 'للتواصل معنا:' : 'You can reach our team at' }} <a href="mailto:{{ config('mail.from.address') }}" style="color:#087f8c">{{ config('mail.from.address') }}</a></p>
<p style="text-align:center;margin:24px 0 0"><a href="https://wa.me/{{ preg_replace('/\D+/', '', config('services.whatsapp.number', '')) }}" style="display:inline-block;background:#168c63;color:#fff;text-decoration:none;border-radius:24px;padding:12px 22px;font-weight:bold">{{ $locale === 'ar' ? 'تواصل عبر واتساب' : 'Contact us on WhatsApp' }}</a></p>
</td></tr><tr><td style="padding:18px 32px;background:#f8fafc;color:#657187;text-align:center;font-size:12px">ZFlow Solutions</td></tr>
</table></td></tr></table></body></html>
