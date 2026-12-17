<!DOCTYPE html>
<html lang="en">
<body style="margin:0;background:#f8fafc;padding:32px;font-family:Arial,sans-serif;color:#1e293b">
    @php($approved = $decision === 'approved')
    <div style="max-width:600px;margin:0 auto;border:1px solid #e2e8f0;border-radius:12px;background:#fff;padding:32px">
        <h1 style="margin:0 0 20px;font-size:22px">
            {{ $approved ? 'Your join request was approved' : 'Your join request was not approved' }}
        </h1>
        <p>Hello {{ $employeeName ?: 'there' }},</p>
        <p>
            {{ $businessOwnerName }}
            {{ $approved ? 'approved' : 'did not approve' }}
            your request to join{{ $businessName ? ' ' . $businessName : ' their business' }}.
        </p>
        @if ($approved)
            <p>You can now sign in to access your employee dashboard.</p>
        @else
            <p>Sorry for the disappointing news. Please contact {{ $businessOwnerName }} if you would like more information.</p>
        @endif
        <p style="margin-top:28px">
            <a href="{{ route('login') }}" style="display:inline-block;border-radius:8px;background:#5b21b6;padding:12px 18px;color:#fff;text-decoration:none">
                Sign in to GarmentHub
            </a>
        </p>
    </div>
</body>
</html>
