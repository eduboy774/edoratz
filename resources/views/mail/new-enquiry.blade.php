<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#F5F7FB;color:#0B1224;font-family:Arial,sans-serif;font-size:16px;line-height:1.5">
    <div style="max-width:560px;margin:0 auto;padding:24px;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px">
        <h1 style="margin:0 0 16px;font-size:20px">New enquiry for {{ $enquiry->company->name }}</h1>
        <p style="margin:0 0 4px"><strong>Name:</strong> {{ $enquiry->name }}</p>
        <p style="margin:0 0 4px"><strong>Phone:</strong> <a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a></p>
        @if ($enquiry->email)
            <p style="margin:0 0 4px"><strong>Email:</strong> {{ $enquiry->email }}</p>
        @endif
        @if ($enquiry->service)
            <p style="margin:0 0 4px"><strong>Service:</strong> {{ $enquiry->service->title }}</p>
        @endif
        <p style="margin:16px 0;padding:16px;background:#F5F7FB;border-radius:8px;white-space:pre-line">{{ $enquiry->message }}</p>
        <p style="margin:0"><a href="https://wa.me/{{ ltrim($enquiry->phone, '+') }}">Reply on WhatsApp</a></p>
    </div>
</body>
</html>
