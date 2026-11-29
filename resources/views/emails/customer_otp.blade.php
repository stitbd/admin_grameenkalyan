<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#f4f6f8; padding:30px 0;">
        <tr>
            <td align="center">

                <table role="presentation" width="480" cellpadding="0" cellspacing="0"
                    style="max-width:480px; width:100%; background-color:#ffffff; border-radius:8px; overflow:hidden;">

                    {{-- Header --}}
                    <tr>
                        <td align="center" style="background-color:#2d6cdf; padding:24px;">
                            <h1 style="margin:0; font-size:22px; color:#ffffff;">
                                {{ config('app.name') }}
                            </h1>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:32px 28px;">
                            <h2 style="margin:0 0 12px; font-size:20px; color:#222222;">
                                Password Reset Request
                            </h2>

                            <p style="margin:0 0 20px; font-size:15px; line-height:1.6; color:#555555;">
                                Hello, we received a request to reset your password.
                                Use the OTP below to continue.
                            </p>

                            {{-- OTP box --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center"
                                        style="background-color:#f0f4ff; border:1px dashed #2d6cdf; border-radius:6px; padding:18px;">
                                        <span
                                            style="font-size:32px; font-weight:bold; letter-spacing:8px; color:#2d6cdf;">
                                            {{ $otp }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:20px 0 0; font-size:14px; line-height:1.6; color:#555555;">
                                This OTP will expire in <strong>10 minutes</strong>.
                            </p>

                            <p style="margin:12px 0 0; font-size:14px; line-height:1.6; color:#555555;">
                                Please do not share this OTP with anyone.
                                If you did not request a password reset, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center"
                            style="background-color:#f9fafb; padding:16px; border-top:1px solid #eeeeee;">
                            <p style="margin:0; font-size:12px; color:#999999;">
                                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
