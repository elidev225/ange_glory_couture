<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ange Glory Couture</title>
</head>
<body style="margin:0;padding:0;background:#F3EDE4;font-family:Georgia,'Times New Roman',serif;color:#0E0338;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F3EDE4;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#FFFFFF;">
                    <tr>
                        <td align="center" style="background:#0E0338;padding:28px 24px;">
                            <img src="{{ asset('img/logo.png') }}" alt="Ange Glory Couture" width="72" height="72" style="display:block;border:0;">
                            <div style="margin-top:10px;font-size:12px;letter-spacing:5px;color:#F3E3C7;text-transform:uppercase;">Ange Glory Couture</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 32px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.7;color:#3B3554;">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="border-top:1px solid #E8DFD2;padding:20px 24px;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#6B6380;">
                            Ange Glory Couture · <a href="{{ route('home') }}" style="color:#8A5A1C;">{{ parse_url(config('app.url'), PHP_URL_HOST) }}</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
