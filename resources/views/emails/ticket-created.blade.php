<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Support Ticket Created - {{ $ticket->ticket_no ?? $ticket->ticket_name ?? 'Ticket' }}</title>
</head>
<body style="margin:0;padding:24px 12px;background:#eef2f7;font-family:Arial,Helvetica,sans-serif;color:#26354f;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;background:#eef2f7;">
        <tr><td align="center">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%;max-width:600px;border-collapse:separate;border-spacing:0;background:#fff;border:1px solid #dce4ef;border-radius:12px;overflow:hidden;">
                <tr><td style="padding:18px 22px;background:#172554;color:#fff;border-bottom:4px solid #f59e0b;">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr>
                        <td width="102" valign="middle" style="padding-right:14px;">
                            @if(!empty($logoPath))<img src="{{ $message->embed($logoPath) }}" alt="{{ $firmName }}" style="display:block;max-width:100px;max-height:48px;border:0;">
                            @else<div style="padding:9px 10px;border-radius:8px;background:#253769;color:#fff;font-size:14px;font-weight:bold;">FableadCRM</div>@endif
                        </td>
                        <td valign="middle" style="border-left:1px solid #3a4b78;padding-left:14px;">
                            <div style="font-size:14px;font-weight:bold;line-height:1.4;">{{ $firmName }}</div>
                            <div style="margin-top:4px;color:#cbd5e1;font-size:9px;font-weight:bold;letter-spacing:1px;">AUTOMATED CRM ACTIVITY NOTIFICATION</div>
                        </td>
                    </tr></table>
                </td></tr>
                <tr><td style="padding:20px 22px 10px;background:#fff;">
                    <div style="margin-bottom:8px;color:#52658b;font-size:10px;font-weight:bold;letter-spacing:1.4px;">CRM ACTIVITY</div>
                    <div style="color:#142344;font-size:19px;font-weight:bold;line-height:1.4;">[Record Created] Support Ticket - {{ $ticket->ticket_name ?? $ticket->ticket_no ?? 'New Ticket' }}</div>
                </td></tr>
                <tr><td style="padding:12px 22px 24px;background:#fff;color:#34445f;font-size:13px;line-height:1.7;">
                    <p style="margin:0 0 14px;">Hello {{ $ticket->customer->name ?? 'there' }},</p>
                    <p style="margin:0 0 16px;">A support ticket has been created in the CRM. Here are the record details:</p>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #dce4ef;border-collapse:collapse;font-size:12px;">
                        <tr><td colspan="2" style="padding:10px 12px;background:#eff6ff;color:#1e3a8a;font-weight:bold;">Record Detail</td></tr>
                        <tr><td width="34%" style="padding:9px 12px;border-top:1px solid #e2e8f0;font-weight:bold;">Ticket</td><td style="padding:9px 12px;border-top:1px solid #e2e8f0;">{{ $ticket->ticket_name ?? 'Support Ticket' }}</td></tr>
                        <tr><td style="padding:9px 12px;border-top:1px solid #e2e8f0;font-weight:bold;">Ticket No.</td><td style="padding:9px 12px;border-top:1px solid #e2e8f0;">{{ $ticket->ticket_no ?? '—' }}</td></tr>
                        <tr><td style="padding:9px 12px;border-top:1px solid #e2e8f0;font-weight:bold;">Customer</td><td style="padding:9px 12px;border-top:1px solid #e2e8f0;">{{ $ticket->customer->name ?? '—' }}</td></tr>
                        <tr><td style="padding:9px 12px;border-top:1px solid #e2e8f0;font-weight:bold;">Priority</td><td style="padding:9px 12px;border-top:1px solid #e2e8f0;">{{ $ticket->priority ?? 'Normal' }}</td></tr>
                        <tr><td style="padding:9px 12px;border-top:1px solid #e2e8f0;font-weight:bold;">Status</td><td style="padding:9px 12px;border-top:1px solid #e2e8f0;">{{ $ticket->status ?? 'Open' }}</td></tr>
                        <tr><td style="padding:9px 12px;border-top:1px solid #e2e8f0;font-weight:bold;">Created On</td><td style="padding:9px 12px;border-top:1px solid #e2e8f0;">{{ $ticket->created_at?->format('d M Y h:i A') }}</td></tr>
                    </table>
                    <p style="margin:16px 0 0;"><strong>Description</strong><br>{{ $ticket->description ?: 'No description provided.' }}</p>
                    <p style="margin:20px 0 0;"><a href="{{ rtrim((string) config('app.url'), '/') }}/dashboard" style="display:inline-block;padding:10px 16px;border-radius:6px;background:#1e3a8a;color:#fff;text-decoration:none;font-size:12px;font-weight:bold;">Open CRM</a></p>
                </td></tr>
                <tr><td align="center" style="padding:15px 20px;background:#172554;color:#dbe4f0;font-size:10px;line-height:1.6;">
                    <strong style="color:#fff;">{{ $firmName }}</strong><br>&copy; {{ date('Y') }} Copyright - {{ $firmName }}
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
