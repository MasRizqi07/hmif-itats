<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Token Surat Suara Rahasia</title>
</head>
{{-- Email clients strip CSS custom properties; inline hex matches DESIGN_V2.md section 2 primitives: --p-gray-50 (#F6F6F7), --p-ink-900 (#1C1C1C), --p-white (#FFFFFF), --p-pink-600 (#D41783), --p-gray-600 (#5A5A60). --}}
<body style="font-family: sans-serif; background-color: #F6F6F7; color: #1C1C1C; line-height: 1.6; max-width: 580px; margin: 0 auto; padding: 24px;">
    <div style="background-color: #FFFFFF; border: 1px solid #1C1C1C; border-radius: 16px; padding: 24px;">
        <h2 style="margin-top: 0; margin-bottom: 8px; color: #1C1C1C;">{{ $election->title }}</h2>
        <p>Halo, <strong>{{ $voterName }}</strong>.</p>
        <p>
            Anda telah meminta tautan surat suara rahasia untuk menggunakan hak pilih pada
            <strong>{{ $election->title }}</strong>. Tautan ini hanya berlaku satu kali dan akan kadaluarsa pada
            <strong>{{ $expiresAtFormatted }} WIB</strong>.
        </p>
        <p style="margin: 24px 0;">
            <a href="{{ $ballotUrl }}" style="display: inline-block; background-color: #D41783; color: #FFFFFF; text-decoration: none; padding: 12px 22px; border-radius: 9999px; font-weight: bold;">
                Buka Surat Suara Rahasia
            </a>
        </p>
        <p style="font-size: 13px; color: #5A5A60;">
            Jika tombol tidak dapat diklik, salin tautan berikut:
            <a href="{{ $ballotUrl }}" style="color: #D41783; word-break: break-all;">{{ $ballotUrl }}</a>
        </p>
        <p style="font-size: 13px; color: #5A5A60; margin-bottom: 0;">
            Jangan bagikan tautan ini kepada siapa pun. Jika Anda tidak merasa meminta tautan ini, abaikan email ini dan segera hubungi panitia pemilu HMIF ITATS.
        </p>
    </div>
</body>
</html>
