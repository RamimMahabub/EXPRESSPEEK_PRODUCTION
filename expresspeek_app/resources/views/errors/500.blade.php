<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Something Went Wrong | Express Peek</title>
    @include('partials.favicon')
    <style>
        body { margin: 0; font-family: Inter, -apple-system, BlinkMacSystemFont, sans-serif; background: #F8FAFC; color: #0B1A3B; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { max-width: 440px; width: 100%; background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; padding: 36px 28px; text-align: center; }
        .logo { height: 36px; margin-bottom: 20px; }
        h1 { margin: 0 0 10px; font-size: 20px; font-weight: 800; color: #0B1A3B; }
        p { margin: 0 0 24px; font-size: 14px; line-height: 1.6; color: #64748B; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; }
        .btn-primary { background: #1652C5; color: #fff; }
        .btn-outline { background: #fff; color: #0B1A3B; border: 1px solid #CBD5E1; }
    </style>
</head>
<body>
    <div class="card">
        <img src="/images/express-peek-logo.webp" alt="Express Peek" class="logo">
        <h1>We hit a temporary snag</h1>
        <p>Please try again in a moment. If you need immediate help with your order or shipment, message our Dhaka team on WhatsApp.</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
            <a href="https://wa.me/8801400659902" target="_blank" rel="noopener noreferrer" class="btn btn-outline">WhatsApp Support</a>
        </div>
    </div>
</body>
</html>
