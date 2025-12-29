<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode OTP Verifikasi Akun</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, Helvetica, sans-serif; background-color:#f5f7fa;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:20px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:500px; background-color:#ffffff; padding:24px; border-radius:8px;">
                    <tr>
                        <td>
                            <p style="margin:0 0 16px 0; font-size:14px; color:#333333;">
                                Yth. Pengguna,
                            </p>

                            <p style="margin:0 0 16px 0; font-size:14px; color:#333333; line-height:1.6;">
                                Berikut adalah kode OTP yang dapat digunakan untuk melakukan verifikasi akun <strong>eBidan</strong>:
                            </p>

                            <div style="text-align:center; margin:24px 0;">
                                <span style="display:inline-block; font-size:24px; letter-spacing:4px; font-weight:bold; color:#2c3e50;">
                                    {{ $code }}
                                </span>
                            </div>

                            <p style="margin:0 0 16px 0; font-size:13px; color:#555555;">
                                Kode ini berlaku hingga:
                                <strong>{{ $expiresAt ? $expiresAt->format('H:i, d-m-Y') : '10 menit' }}</strong>.
                            </p>

                            <p style="margin:0 0 24px 0; font-size:13px; color:#555555; line-height:1.6;">
                                Demi keamanan akun Anda, mohon untuk tidak membagikan kode OTP ini kepada pihak mana pun.
                            </p>

                            <p style="margin:0; font-size:13px; color:#555555;">
                                Hormat kami,<br>
                                <strong>Admin E-Akta</strong>
                            </p>
                        </td>
                    </tr>
                </table>

                <p style="margin-top:16px; font-size:12px; color:#999999;">
                    Email ini dikirim secara otomatis. Mohon tidak membalas email ini.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
