<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Sensasi Coffe</title>
</head>
<body style="margin:0;padding:0;background-color:#F7ECE9;font-family:Arial,Helvetica,sans-serif;color:#2D1410;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#F7ECE9;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background-color:#FFFFFF;border-radius:14px;overflow:hidden;border:1px solid #F0D2CC;">
                    <tr>
                        <td style="background-color:#E62609;padding:22px 24px;text-align:center;">
                            <div style="font-size:22px;font-weight:800;color:#FFFFFF;letter-spacing:0.3px;">Sensasi Coffe</div>
                            <div style="font-size:13px;color:#FFE3DD;margin-top:4px;">Reset Password Akun Panel</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 24px;">
                            <p style="margin:0 0 12px;font-size:16px;font-weight:700;color:#5C0D0C;">
                                Halo, {{ $name }}!
                            </p>
                            <p style="margin:0 0 16px;font-size:14px;line-height:1.6;color:#3D201B;">
                                Kami menerima permintaan untuk mengatur ulang password akun Sensasi Coffe Anda. Silakan klik tombol di bawah ini untuk membuat password baru:
                            </p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:22px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $url }}"
                                           style="display:inline-block;background-color:#E62609;color:#FFFFFF;text-decoration:none;font-weight:700;font-size:15px;padding:13px 28px;border-radius:10px;">
                                            Atur Ulang Password
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:0 0 12px;font-size:13px;line-height:1.5;color:#6E453D;">
                                Tautan ini berlaku selama <strong>{{ $expire }} menit</strong>. Jika Anda tidak merasa meminta reset password, abaikan email ini.
                            </p>
                            <p style="margin:18px 0 0;padding-top:14px;border-top:1px solid #F0D2CC;font-size:12px;line-height:1.5;color:#7A5650;word-break:break-all;">
                                Jika tombol tidak berfungsi, salin dan buka tautan berikut di browser Anda:<br>
                                <a href="{{ $url }}" style="color:#E62609;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#FFF5F2;padding:14px 24px;text-align:center;font-size:12px;color:#7A5650;">
                            &copy; {{ date('Y') }} Sensasi Coffe
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
