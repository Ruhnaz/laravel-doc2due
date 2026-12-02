<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:0;background:#F9F7F3;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F9F7F3;margin:0;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border:1px solid #EAE7E1;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="background:#363bb8;padding:22px 28px;font-family:Arial,Helvetica,sans-serif;font-size:18px;font-weight:700;color:#ffffff;">Doc2Due</td>
                    </tr>
                    <tr>
                        <td style="padding:28px;font-family:Arial,Helvetica,sans-serif;color:#1B1F4B;">
                            <p style="margin:0 0 14px;">
                                @if ($daysBefore === 0)
                                    <span style="display:inline-block;background:#FBE9E9;color:#A93A3A;border-radius:999px;padding:6px 12px;font-size:12px;font-weight:700;">Expires today</span>
                                @else
                                    <span style="display:inline-block;background:#FBF0E0;color:#8F5A14;border-radius:999px;padding:6px 12px;font-size:12px;font-weight:700;">Expiring soon</span>
                                @endif
                            </p>
                            <h1 style="margin:0 0 12px;font-size:24px;line-height:1.3;color:#1B1F4B;">{{ $document->title }}</h1>
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.6;color:#292D35;">
                                @if ($daysBefore === 0)
                                    This document expires today. Renew it with the issuer, then update the date in Doc2Due.
                                @else
                                    This document expires in {{ $daysBefore }} days. There is still time to renew it before the date.
                                @endif
                            </p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #EAE7E1;border-radius:12px;">
                                <tr>
                                    <td style="padding:12px 16px;border-bottom:1px solid #EAE7E1;font-size:13px;color:#62626E;width:140px;">Document</td>
                                    <td style="padding:12px 16px;border-bottom:1px solid #EAE7E1;font-size:14px;color:#1B1F4B;">{{ $document->title }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 16px;border-bottom:1px solid #EAE7E1;font-size:13px;color:#62626E;">Category</td>
                                    <td style="padding:12px 16px;border-bottom:1px solid #EAE7E1;font-size:14px;color:#1B1F4B;">{{ $document->category->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 16px;border-bottom:1px solid #EAE7E1;font-size:13px;color:#62626E;">Expiry date</td>
                                    <td style="padding:12px 16px;border-bottom:1px solid #EAE7E1;font-size:14px;color:#1B1F4B;">{{ $document->expiry_date->format('M j, Y') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 16px;font-size:13px;color:#62626E;">Days remaining</td>
                                    <td style="padding:12px 16px;font-size:14px;color:#1B1F4B;">{{ $daysBefore === 0 ? 'Expires today' : $daysBefore.' days' }}</td>
                                </tr>
                            </table>
                            <p style="margin:24px 0 0;">
                                <a href="{{ route('documents.index') }}" style="display:inline-block;background:#363bb8;color:#ffffff;text-decoration:none;padding:14px 22px;border-radius:10px;font-size:14px;font-weight:700;">View documents</a>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 28px 24px;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;color:#62626E;">You receive this because you are an admin of the company that owns this document. Reminder emails are sent at 30, 15 and 7 days, and on the expiry day.</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
