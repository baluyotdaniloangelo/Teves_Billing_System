<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $title }}</title>
    <style>
        @@media only screen and (max-width: 640px) {
            .reset-shell { padding: 12px 6px !important; }
            .reset-header { padding: 18px !important; }
            .reset-content { padding: 25px 19px !important; }
            .reset-footer { padding: 17px 18px !important; }
            .reset-title { font-size: 24px !important; line-height: 30px !important; }
            .credential-value { word-break: break-word !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f0; color:#173237; font-family:Arial, Helvetica, sans-serif;">
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
        {{ $body }} Use the sign-in details in this email to access your account.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f1f5f0" style="width:100%; border-collapse:collapse; background-color:#f1f5f0;">
        <tr>
            <td class="reset-shell" align="center" style="padding:28px 12px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:100%; max-width:640px; border-collapse:separate; border-spacing:0; overflow:hidden; border:1px solid #e1e8e1; border-radius:12px; background-color:#ffffff;">
                    <tr>
                        <td height="5" bgcolor="#ef7049" style="height:5px; line-height:5px; font-size:0; background-color:#ef7049;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="reset-header" bgcolor="#173237" style="padding:22px 30px; background-color:#173237;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse;">
                                <tr>
                                    <td valign="middle" style="color:#ffffff;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
                                            <tr>
                                                <td width="38" height="38" align="center" valign="middle" bgcolor="#ef7049" style="width:38px; height:38px; border-radius:9px; background-color:#ef7049; color:#ffffff; font-size:19px; font-weight:bold;">T</td>
                                                <td style="padding-left:11px; color:#ffffff;">
                                                    <div style="font-size:13px; line-height:18px; font-weight:bold; letter-spacing:1px;">TEVES BILLING SYSTEM</div>
                                                    <div style="padding-top:2px; color:#c5d1c9; font-size:10px; line-height:14px; letter-spacing:1px;">ACCOUNT NOTIFICATION</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td align="right" valign="middle" style="color:#e5eee7; font-size:11px; line-height:16px;">{{ $title }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="reset-content" style="padding:32px 38px 30px;">
                            <p style="margin:0 0 9px; color:#ef7049; font-size:11px; line-height:15px; font-weight:bold; letter-spacing:1.4px; text-transform:uppercase;">Account security</p>
                            <h1 class="reset-title" style="margin:0; color:#173237; font-size:27px; line-height:33px; font-weight:bold; letter-spacing:-.4px;">Your password has been reset</h1>
                            <p style="margin:24px 0 7px; color:#173237; font-size:15px; line-height:21px; font-weight:bold;">Hi {{ $name }},</p>
                            <p style="margin:0; color:#71827e; font-size:14px; line-height:22px;">{{ $body }} Sign in using the account details below.</p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f4f7f2" style="width:100%; margin-top:23px; border:1px solid #e0e8e1; border-radius:10px; background-color:#f4f7f2;">
                                <tr>
                                    <td style="padding:17px 20px 14px; color:#71827e; font-size:10px; line-height:14px; font-weight:bold; letter-spacing:1px; text-transform:uppercase;">Username</td>
                                </tr>
                                <tr>
                                    <td class="credential-value" style="padding:0 20px 17px; color:#173237; font-size:15px; line-height:20px; font-weight:bold; overflow-wrap:anywhere;">{{ $user_name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 20px 7px; border-top:1px solid #e0e8e1; color:#71827e; font-size:10px; line-height:14px; font-weight:bold; letter-spacing:1px; text-transform:uppercase;">Temporary password</td>
                                </tr>
                                <tr>
                                    <td class="credential-value" style="padding:0 20px 18px; color:#168b84; font-family:Consolas, 'Courier New', monospace; font-size:18px; line-height:24px; font-weight:bold; letter-spacing:2px; overflow-wrap:anywhere;">{{ $user_new_password }}</td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#fff8f3" style="width:100%; margin-top:18px; border-left:3px solid #ef7049; background-color:#fff8f3;">
                                <tr>
                                    <td style="padding:12px 14px; color:#71827e; font-size:12px; line-height:18px;">Keep these sign-in details private. If you did not request this reset, contact your system administrator.</td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; margin-top:24px; border-collapse:collapse;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/') }}" style="display:inline-block; padding:13px 20px; border-radius:8px; background-color:#173237; color:#ffffff; font-size:13px; line-height:18px; font-weight:bold; text-decoration:none;">Go to Teves Billing System&nbsp; &#8594;</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:9px 0 0; color:#71827e; font-size:11px; line-height:16px; text-align:center;">Sign in with the temporary password above.</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="reset-footer" align="center" style="padding:18px 30px 21px; border-top:1px solid #e2e9e3; color:#71827e; font-size:11px; line-height:17px;">
                            This is an automated account message from Teves Billing System.<br>Please do not reply to this email.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
