<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil</title>
    <style>
        /* CSS Inline untuk kompatibilitas Email Client */
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; color: #333; }
        .container { max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { background: linear-gradient(135deg, #1a56db 0%, #0e9f6e 100%); padding: 30px; text-align: center; color: white; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 800; }
        .content { padding: 30px; }
        .greeting { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .text { font-size: 14px; line-height: 1.6; color: #475569; margin-bottom: 20px; }
        .code-box { background-color: #f1f5f9; border: 2px dashed #94a3b8; text-align: center; padding: 20px; margin: 25px 0; border-radius: 8px; }
        .code-label { font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 5px; }
        .code { font-size: 28px; font-weight: bold; color: #1a56db; letter-spacing: 4px; font-family: 'Courier New', Courier, monospace; }
        .footer { background-color: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Pendaftaran Berhasil!</h1>
        </div>

        <!-- Konten -->
        <div class="content">
            <p class="greeting">Halo, {{ $registration->nama_lengkap }}!</p>
            <p class="text">
                Terima kasih telah melakukan pendaftaran pada program <strong>{{ $registration->program->nama }}</strong> 
                di Kabupaten <strong>{{ $registration->program->kabupaten->nama }}</strong>. 
                Data Anda telah berhasil kami terima.
            </p>
            <p class="text">Berikut adalah Kode Registrasi Anda:</p>

            <!-- Kotak Kode Registrasi -->
            <div class="code-box">
                <div class="code-label">Kode Registrasi</div>
                <div class="code">{{ $registration->kode_registrasi }}</div>
            </div>

            <p class="text">
                <strong>Penting:</strong> Silakan simpan kode registrasi di atas. Anda dapat menggunakan kode tersebut untuk mengecek status kelulusan di website kami.
            </p>
            <p class="text">
                Sebagai informasi, kami juga telah melampirkan <strong>Bukti Pendaftaran (PDF)</strong> pada email ini. Silakan unduh dan simpan dengan baik.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} LP3TKP SIKLOP - Yayasan Pendidikan Papua.<br>
            Email ini dikirim secara otomatis oleh sistem, mohon tidak membalas email ini.
        </div>
    </div>
</body>
</html>