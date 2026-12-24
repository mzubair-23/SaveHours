{{-- Tables and inline styles, because Outlook and Gmail ignore most CSS --}}
@php($font = "font-family:'Segoe UI',Helvetica,Arial,sans-serif;")
<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $heading }}</title>
</head>
<body style="margin:0;padding:0;background:#F5F5F0;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F5F0;">
    <tr><td align="center" style="padding:32px 14px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;">
        <tr><td style="background:#111111;border-radius:16px 16px 0 0;padding:22px 32px;">
          <table role="presentation" cellpadding="0" cellspacing="0"><tr>
            <td><img src="{{ $message->embed(public_path('assets/images/apple-touch-icon.png')) }}" width="40" height="40" alt="" style="display:block;border:0;"></td>
            <td style="{{ $font }}padding-left:10px;font-size:20px;font-weight:700;color:#FFFFFF;">SaveHours</td>
          </tr></table>
        </td></tr>
        <tr><td style="background:#D4FF3F;height:5px;line-height:5px;font-size:0;">&nbsp;</td></tr>
        <tr><td style="background:#FFFFFF;padding:32px;">
          <h1 style="{{ $font }}margin:0 0 6px;font-size:25px;line-height:1.25;color:#111111;">{{ $heading }}</h1>
          <p style="{{ $font }}margin:0 0 24px;font-size:14px;color:#66665F;">Received {{ now('Europe/London')->format('l j F Y, g:i A') }} (UK time)</p>

          <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #E1E1D9;">
            @foreach ($rows as $label => $value)
            <tr>
              <td width="34%" valign="top" style="{{ $font }}padding:12px 12px 12px 0;border-bottom:1px solid #E1E1D9;font-size:14px;color:#66665F;">{{ $label }}</td>
              <td valign="top" style="{{ $font }}padding:12px 0;border-bottom:1px solid #E1E1D9;font-size:15px;font-weight:600;color:#111111;word-break:break-word;">{{ $value }}</td>
            </tr>
            @endforeach
          </table>

          @foreach ($long as $label => $value)
          <p style="{{ $font }}margin:26px 0 8px;font-size:14px;color:#66665F;">{{ $label }}</p>
          <div style="{{ $font }}padding:18px 20px;background:#F5F5F0;border-radius:12px;font-size:15px;line-height:1.6;color:#111111;word-break:break-word;">{!! nl2br(e($value)) !!}</div>
          @endforeach

          @if ($hasCv)
          <p style="{{ $font }}margin:26px 0 0;font-size:15px;color:#111111;"><strong>The CV is attached to this email.</strong></p>
          @endif

          @unless ($formName === 'Newsletter')
          <table role="presentation" cellpadding="0" cellspacing="0" style="margin-top:28px;"><tr>
            <td style="background:#111111;border-radius:100px;"><a href="mailto:{{ $details['email'] }}?subject={{ rawurlencode('Re: your message to SaveHours') }}" style="{{ $font }}display:inline-block;padding:14px 28px;font-size:15px;font-weight:700;color:#FFFFFF;text-decoration:none;">Reply to {{ $details['name'] ?? 'sender' }}</a></td>
          </tr></table>
          @endunless
        </td></tr>
        <tr><td style="{{ $font }}background:#FFFFFF;border-top:1px solid #E1E1D9;border-radius:0 0 16px 16px;padding:18px 32px;font-size:13px;color:#66665F;">Sent from a form on the SaveHours website. Replying to this email also goes straight to the sender.</td></tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
