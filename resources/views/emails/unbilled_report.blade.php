@php
    $reportRows = collect($data ?? []);
    $grandTotal = (float) $reportRows->sum('total_unbilled_amount');
    $recordTotal = (int) $reportRows->sum('unbilled_count');
    $clientTotal = $reportRows->count();
    $generatedAt = now()->format('M d, Y h:i A');
    $formatDate = function ($value) {
        if (empty($value)) {
            return '—';
        }

        try {
            return \Carbon\Carbon::parse($value)->format('M d, Y');
        } catch (\Throwable $exception) {
            return (string) $value;
        }
    };
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>Unbilled Client Report</title>
    <style>
        @media only screen and (max-width: 640px) {
            .email-shell { padding: 12px 6px !important; }
            .email-content { padding: 24px 18px !important; }
            .email-header { padding: 18px !important; }
            .email-footer { padding: 16px 18px !important; }
            .summary-cell { display: block !important; width: 100% !important; padding: 0 0 8px !important; }
            .summary-cell-last { padding-bottom: 0 !important; }
            .report-table th, .report-table td { padding: 9px 6px !important; font-size: 11px !important; }
            .report-client { min-width: 115px !important; }
            .report-amount { white-space: normal !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f0; font-family:Arial, Helvetica, sans-serif; color:#173237;">
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
        {{ number_format($recordTotal) }} unbilled records across {{ number_format($clientTotal) }} clients need billing attention.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f1f5f0" style="width:100%; border-collapse:collapse; background-color:#f1f5f0;">
        <tr>
            <td class="email-shell" align="center" style="padding:28px 12px;">
                <table role="presentation" class="email-container" width="640" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:100%; max-width:640px; border-collapse:separate; border-spacing:0; background-color:#ffffff; border:1px solid #e1e8e1; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td height="5" bgcolor="#ef7049" style="height:5px; line-height:5px; font-size:0; background-color:#ef7049;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="email-header" bgcolor="#173237" style="padding:22px 30px; background-color:#173237;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse;">
                                <tr>
                                    <td valign="middle" style="color:#ffffff;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
                                            <tr>
                                                <td width="38" height="38" align="center" valign="middle" bgcolor="#ef7049" style="width:38px; height:38px; border-radius:9px; background-color:#ef7049; color:#ffffff; font-size:19px; font-weight:bold;">T</td>
                                                <td style="padding-left:11px; color:#ffffff;">
                                                    <div style="font-size:13px; line-height:18px; font-weight:bold; letter-spacing:1px;">TEVES BILLING SYSTEM</div>
                                                    <div style="padding-top:2px; color:#c5d1c9; font-size:10px; line-height:14px; letter-spacing:1px;">FINANCE REPORTS</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td align="right" valign="middle" style="color:#e5eee7; font-size:11px; line-height:16px;">AUTOMATED REPORT</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="email-content" style="padding:30px;">
                            <p style="margin:0 0 8px; color:#ef7049; font-size:11px; line-height:15px; font-weight:bold; letter-spacing:1.4px; text-transform:uppercase;">Billing follow-up</p>
                            <h1 style="margin:0; color:#173237; font-size:26px; line-height:32px; font-weight:bold; letter-spacing:-.4px;">Unbilled Client Report</h1>
                            <p style="margin:9px 0 0; color:#71827e; font-size:14px; line-height:21px;">Here is the current list of billing records that still need a receivable.</p>
                            <p style="margin:17px 0 0; color:#71827e; font-size:12px; line-height:18px;">Report date&nbsp; <strong style="color:#173237;">{{ $generatedAt }}</strong></p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; margin-top:20px; border-collapse:separate; border-spacing:0;">
                                <tr>
                                    <td class="summary-cell" width="42%" valign="top" style="width:42%; padding:0 8px 0 0;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f7faf6" style="width:100%; border:1px solid #e2e9e3; border-radius:9px; background-color:#f7faf6;">
                                            <tr><td style="padding:13px 14px 4px; color:#71827e; font-size:10px; line-height:14px; font-weight:bold; letter-spacing:.8px;">TOTAL UNBILLED</td></tr>
                                            <tr><td style="padding:0 14px 14px; color:#168b84; font-size:21px; line-height:27px; font-weight:bold; white-space:nowrap;">₱{{ number_format($grandTotal, 2) }}</td></tr>
                                        </table>
                                    </td>
                                    <td class="summary-cell" width="29%" valign="top" style="width:29%; padding:0 4px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f7faf6" style="width:100%; border:1px solid #e2e9e3; border-radius:9px; background-color:#f7faf6;">
                                            <tr><td style="padding:13px 14px 4px; color:#71827e; font-size:10px; line-height:14px; font-weight:bold; letter-spacing:.8px;">RECORDS</td></tr>
                                            <tr><td style="padding:0 14px 14px; color:#173237; font-size:20px; line-height:27px; font-weight:bold;">{{ number_format($recordTotal) }}</td></tr>
                                        </table>
                                    </td>
                                    <td class="summary-cell summary-cell-last" width="29%" valign="top" style="width:29%; padding:0 0 0 8px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f7faf6" style="width:100%; border:1px solid #e2e9e3; border-radius:9px; background-color:#f7faf6;">
                                            <tr><td style="padding:13px 14px 4px; color:#71827e; font-size:10px; line-height:14px; font-weight:bold; letter-spacing:.8px;">CLIENTS</td></tr>
                                            <tr><td style="padding:0 14px 14px; color:#173237; font-size:20px; line-height:27px; font-weight:bold;">{{ number_format($clientTotal) }}</td></tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; margin-top:26px; border-collapse:collapse;">
                                <tr>
                                    <td style="padding:0 0 11px; color:#173237; font-size:15px; line-height:20px; font-weight:bold;">Clients to review</td>
                                    <td align="right" style="padding:0 0 11px; color:#71827e; font-size:11px; line-height:16px;">Sorted by unbilled amount</td>
                                </tr>
                            </table>

                            <table role="presentation" class="report-table" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse; font-family:Arial, Helvetica, sans-serif;">
                                <thead>
                                    <tr bgcolor="#173237" style="background-color:#173237; color:#ffffff;">
                                        <th align="left" style="padding:11px 10px; color:#ffffff; font-size:10px; line-height:14px; font-weight:bold; letter-spacing:.5px;">CLIENT / RECORDS</th>
                                        <th align="right" style="padding:11px 10px; color:#ffffff; font-size:10px; line-height:14px; font-weight:bold; letter-spacing:.5px; white-space:nowrap;">TOTAL AMOUNT</th>
                                        <th align="left" style="padding:11px 10px; color:#ffffff; font-size:10px; line-height:14px; font-weight:bold; letter-spacing:.5px;">COVERED PERIOD</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reportRows as $index => $row)
                                        @php
                                            $firstDate = $formatDate($row->first_transaction_date ?? null);
                                            $lastDate = $formatDate($row->last_transaction_date ?? null);
                                            $rowColor = $index % 2 === 0 ? '#fbfcfa' : '#ffffff';
                                        @endphp
                                        <tr bgcolor="{{ $rowColor }}" style="background-color:{{ $rowColor }};">
                                            <td class="report-client" valign="top" style="min-width:150px; padding:12px 10px; border-bottom:1px solid #e5ebe5; color:#173237; font-size:12px; line-height:17px;">
                                                <strong>{{ $row->client_name }}</strong>
                                                <div style="padding-top:3px; color:#71827e; font-size:11px; line-height:15px;">{{ number_format((int) $row->unbilled_count) }} records</div>
                                            </td>
                                            <td class="report-amount" align="right" valign="top" style="padding:12px 10px; border-bottom:1px solid #e5ebe5; color:#173237; font-size:12px; line-height:17px; font-weight:bold; white-space:nowrap;">₱{{ number_format((float) $row->total_unbilled_amount, 2) }}</td>
                                            <td valign="top" style="padding:12px 10px; border-bottom:1px solid #e5ebe5; color:#71827e; font-size:11px; line-height:16px; white-space:nowrap;">{{ $firstDate }}<br><span style="color:#a5b1ac;">to</span><br>{{ $lastDate }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" align="center" style="padding:22px 12px; border-bottom:1px solid #e5ebe5; color:#71827e; font-size:13px; line-height:19px;">There are no unbilled records at this time.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr bgcolor="#f1f5f0" style="background-color:#f1f5f0;">
                                        <td style="padding:13px 10px; color:#173237; font-size:12px; line-height:17px; font-weight:bold;">TOTAL<br><span style="color:#71827e; font-size:10px; font-weight:normal;">{{ number_format($recordTotal) }} records · {{ number_format($clientTotal) }} clients</span></td>
                                        <td align="right" style="padding:13px 10px; color:#168b84; font-size:13px; line-height:17px; font-weight:bold; white-space:nowrap;">₱{{ number_format($grandTotal, 2) }}</td>
                                        <td style="padding:13px 10px;">&nbsp;</td>
                                    </tr>
                                </tfoot>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; margin-top:23px; border-collapse:collapse;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/billing') }}" style="display:inline-block; padding:12px 20px; border-radius:7px; background-color:#173237; color:#ffffff; font-size:13px; line-height:18px; font-weight:bold; text-decoration:none;">Review unbilled items&nbsp; &#8594;</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:11px 0 0; color:#8a9994; font-size:11px; line-height:16px; text-align:center;">Sign in to Teves Billing System to review the billing queue.</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="email-footer" align="center" style="padding:18px 30px 22px; border-top:1px solid #e2e9e3; color:#71827e; font-size:11px; line-height:17px;">
                            This is an automated report from Teves Billing System.<br>Please do not reply to this email.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
