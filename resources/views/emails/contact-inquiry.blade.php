<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Inquiry</title>
</head>
<body style="margin:0; padding:0; background-color:#f5f7fb; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f5f7fb; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="640" cellspacing="0" cellpadding="0" border="0" style="background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 8px 24px rgba(15,23,42,0.08);">
                    <tr>
                        <td style="background:linear-gradient(90deg, #0f172a 0%, #1d4ed8 100%); padding:28px 32px; color:#ffffff;">
                            <h2 style="margin:0; font-size:24px;">New Contact Inquiry</h2>
                            <p style="margin:8px 0 0; opacity:0.9;">A visitor has just submitted a request through the contact form.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px;">
                            <p style="margin:0 0 16px; font-size:16px;">Here are the details:</p>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="8" border="0" style="border-collapse:collapse;">
                                <tr>
                                    <td style="font-weight:bold; width:140px; color:#374151;">Full name</td>
                                    <td style="color:#111827;">{{ $data['full_name'] ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold; color:#374151;">Email</td>
                                    <td style="color:#111827;">{{ $data['email'] ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold; color:#374151;">Phone</td>
                                    <td style="color:#111827;">{{ $data['phone_number'] ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold; color:#374151;">Company</td>
                                    <td style="color:#111827;">{{ $data['company_name'] ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold; color:#374151;">Job title</td>
                                    <td style="color:#111827;">{{ $data['job_title'] ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold; color:#374151;">Service</td>
                                    <td style="color:#111827;">{{ $data['service'] ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold; color:#374151;">Channel</td>
                                    <td style="color:#111827;">{{ $data['channel'] ?? '—' }}</td>
                                </tr>
                            </table>

                            <div style="margin:24px 0 12px; padding:16px; border-left:4px solid #2563eb; background:#f8fafc; border-radius:8px;">
                                <p style="margin:0 0 8px; font-weight:bold; color:#111827;">Message</p>
                                <p style="margin:0; line-height:1.6; color:#374151; white-space:pre-wrap;">{{ $data['message'] ?? '—' }}</p>
                            </div>

                            @if(!empty($data['others']))
                                <div style="margin-top:16px; padding:14px 16px; background:#fff7ed; border-radius:8px; color:#9a2c00;">
                                    <strong>Additional details:</strong><br>
                                    {{ $data['others'] }}
                                </div>
                            @endif

                            <p style="margin:24px 0 0; color:#6b7280; font-size:13px;">
                                If this is not for you, please do not reply to this message.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
