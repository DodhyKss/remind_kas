<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7fb; margin: 0; padding: 0; }
        .container { max-width: 560px; margin: 30px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(58,110,165,0.08); }
        .header { background: linear-gradient(135deg, #3b7dd8, #2563a8); padding: 28px 32px; text-align: center; }
        .header h1 { color: #ffffff; font-size: 18px; margin: 0 0 4px 0; font-weight: 700; }
        .header p { color: rgba(255,255,255,0.8); font-size: 12px; margin: 0; }
        .badge { display: inline-block; padding: 5px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; margin: 0 0 16px 0; }
        .badge-info { background: #e0f0fb; color: #3b7dd8; }
        .badge-warning { background: #fff3cd; color: #d4940a; }
        .badge-danger { background: #fdeced; color: #dc3545; }
        .body { padding: 28px 32px; }
        .body p { color: #3d5a76; font-size: 14px; line-height: 1.7; margin: 0 0 14px 0; }
        .message-box { background: #f8fbfe; border-left: 4px solid #3b7dd8; border-radius: 0 10px 10px 0; padding: 16px 20px; margin: 20px 0; }
        .message-box p { color: #18283c; font-size: 14px; line-height: 1.6; margin: 0; font-weight: 500; }
        .footer { background: #f8fbfe; padding: 18px 32px; text-align: center; border-top: 1px solid #f0f6fc; }
        .footer p { color: #aabfd4; font-size: 11px; margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>&#128276; Notifikasi Kelas</h1>
            <p>Sistem Pengingat Kas Kelas</p>
        </div>
        <div class="body">
            <p>Halo,</p>
            <p>Anda menerima notifikasi baru dari bendahara kelas.</p>

            <div style="text-align: center;">
                @if($jenisNotif == 'Peringatan')
                    <span class="badge badge-danger">{{ $jenisNotif }}</span>
                @elseif($jenisNotif == 'Pengumuman')
                    <span class="badge badge-warning">{{ $jenisNotif }}</span>
                @else
                    <span class="badge badge-info">{{ $jenisNotif }}</span>
                @endif
            </div>

            <div class="message-box">
                <p>{{ $isiNotif }}</p>
            </div>

            <p style="font-size: 12px; color: #aabfd4; margin-top: 24px;">
                Dikirim pada: {{ \Carbon\Carbon::parse($tanggalNotif)->format('d M Y, H:i') }} WIB
            </p>
        </div>
        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh sistem Remind Kas Kelas.</p>
        </div>
    </div>
</body>
</html>
