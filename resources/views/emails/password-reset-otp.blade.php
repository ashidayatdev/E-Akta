<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password OTP</title>
</head>
<body style="margin:0; padding:0; background-color:#f5f7fa; font-family: Arial, Helvetica, sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:24px;">
    <tr>
        <td align="center">

            <!-- Container -->
            <table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px; background-color:#ffffff; border-radius:10px; overflow:hidden;">
                
                <!-- Header -->
                <tr>
                    <td style="background:linear-gradient(135deg,#2563eb,#1e40af); padding:28px; text-align:center;">
                        <h1 style="margin:0; font-size:20px; color:#ffffff;">
                            Reset Password
                        </h1>
                        <p style="margin:6px 0 0; font-size:13px; color:#e0e7ff;">
                            e-Akta Kelahiran Digital
                        </p>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:28px; color:#374151; font-size:14px; line-height:1.6;">
                        <p style="margin:0 0 14px;">
                            Halo,
                        </p>

                        <p style="margin:0 0 18px;">
                            Anda menerima email ini karena mengajukan permintaan reset password.
                            Silakan gunakan kode OTP berikut untuk melanjutkan proses:
                        </p>

                        <!-- OTP -->
                        <div style="text-align:center; margin:24px 0;">
                            <span style="
                                display:inline-block;
                                padding:14px 22px;
                                font-size:26px;
                                letter-spacing:6px;
                                font-weight:bold;
                                color:#1e40af;
                                background-color:#eef2ff;
                                border-radius:8px;">
                                {{ $otp }}
                            </span>
                        </div>

                        <!-- Alert -->
                        <div style="
                            background-color:#fffbeb;
                            border:1px solid #fde68a;
                            padding:14px;
                            border-radius:8px;
                            margin-bottom:18px;
                            color:#92400e;
                            font-size:13px;">
                            <strong>Penting:</strong>
                            Kode ini hanya berlaku sampai
                            <strong>{{ $expiresAt->format('H:i') }}</strong>
                            ({{ $expiresAt->diffForHumans() }}).
                        </div>

                        <p style="margin:0 0 14px;">
                            Jangan membagikan kode ini kepada siapa pun demi keamanan akun Anda.
                        </p>

                        <p style="margin:0;">
                            Jika Anda tidak merasa meminta reset password, silakan abaikan email ini
                            atau hubungi admin terkait.
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="padding:20px 28px; border-top:1px solid #e5e7eb; font-size:12px; color:#6b7280;">
                        <p style="margin:0;">
                            <strong>Tim e-Akta Kelahiran Digital</strong><br>
                            Dinas Kependudukan dan Pencatatan Sipil
                        </p>
                        <p style="margin:10px 0 0;">
                            Email ini dikirim secara otomatis. Mohon tidak membalas email ini.
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>
</body>
</html>
