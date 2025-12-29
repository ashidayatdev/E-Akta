<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemberitahuan Penonaktifan Akun</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, Helvetica, sans-serif; background-color:#f5f7fa;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:20px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:500px; background-color:#ffffff; padding:24px; border-radius:8px;">
                    <tr>
                        <td>
                            <p style="margin:0 0 16px 0; font-size:14px; color:#333333;">
                                Yth. {{ Auth::user()->person->first_name }} {{ Auth::user()->person->last_name }},
                            </p>

                            <p style="margin:0 0 16px 0; font-size:14px; color:#333333; line-height:1.6;">
                                Kami informasikan bahwa akun Anda pada sistem <strong>E-Akta</strong> saat ini telah <strong>dinonaktifkan</strong>.
                            </p>

                            <p style="margin:0 0 16px 0; font-size:14px; color:#333333; line-height:1.6;">
                                Dengan demikian, Anda tidak dapat mengakses layanan maupun fitur yang tersedia dalam aplikasi hingga status akun diaktifkan kembali.
                            </p>

                            <p style="margin:0 0 24px 0; font-size:13px; color:#555555; line-height:1.6;">
                                Apabila Anda merasa penonaktifan ini merupakan suatu kekeliruan atau memerlukan bantuan lebih lanjut, silakan menghubungi tim dukungan kami.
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
