<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pendaftaran - {{ $registration->kode_registrasi }}</title>
    <style>
        /* CSS Khusus untuk DomPDF */
        @page { margin: 40px; }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 12px; 
            color: #333;
            line-height: 1.5;
        }
        
        /* Header Surat */
        .header { 
            text-align: center; 
            border-bottom: 3px double #1a56db; 
            padding-bottom: 15px; 
            margin-bottom: 25px; 
        }
        .header h2 { 
            margin: 0 0 5px 0; 
            color: #1a56db; 
            font-size: 20px;
            letter-spacing: 1px;
        }
        .header p { 
            margin: 0; 
            font-size: 11px; 
            color: #666; 
        }
        
        /* Kotak Kode Registrasi */
        .kode-box { 
            background-color: #f1f5f9; 
            border: 2px dashed #94a3b8; 
            text-align: center; 
            padding: 20px; 
            margin-bottom: 25px; 
            border-radius: 8px;
        }
        .kode-label {
            font-size: 10px;
            color: #64748b;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .kode-text { 
            font-size: 26px; 
            font-weight: bold; 
            color: #1a56db; 
            letter-spacing: 3px;
            font-family: 'Courier New', Courier, monospace;
        }

        /* Tabel Data */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px;
        }
        th, td { 
            padding: 10px 12px; 
            text-align: left; 
            border-bottom: 1px solid #e2e8f0; 
        }
        .label { 
            font-weight: bold; 
            width: 35%; 
            color: #475569;
            background-color: #f8fafc;
        }
        
        /* Badge Status */
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 11px;
        }
        .status-pending { background-color: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
        .status-diterima { background-color: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        .status-ditolak { background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        /* Footer & Catatan */
        .note-box {
            background-color: #f8fafc;
            border-left: 4px solid #1a56db;
            padding: 15px;
            font-size: 11px;
            color: #475569;
            margin-top: 30px;
        }
        .footer { 
            margin-top: 50px; 
            text-align: center; 
            font-size: 10px; 
            color: #94a3b8; 
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }
    </style>
</head>
<body>

    <!-- Header Yayasan -->
    <div class="header">
        <h2>LP3TKP SIKLOP - YAYASAN PENDIDIKAN PAPUA</h2>
        <p>Jl. Pendidikan No. 123, Jayapura, Papua | Email: info@yayasanpapua.id | Telp: (0967) 123-456</p>
        <p style="margin-top: 8px; font-weight: bold; font-size: 14px; color: #1e293b;">BUKTI PENDAFTARAN ONLINE</p>
    </div>

    <!-- Kode Registrasi -->
    <div class="kode-box">
        <div class="kode-label">Kode Registrasi Anda</div>
        <div class="kode-text">{{ $registration->kode_registrasi }}</div>
    </div>

    <!-- Data Pendaftar -->
    <table>
        <tr>
            <td class="label">Nama Lengkap</td>
            <td><strong>{{ $registration->nama_lengkap }}</strong></td>
        </tr>
        <tr>
            <td class="label">NIK</td>
            <td>{{ $registration->nik }}</td>
        </tr>
        <tr>
            <td class="label">Pendidikan Terakhir</td>
            <td>{{ $registration->pendidikan_terakhir }}</td>
        </tr>
        <tr>
            <td class="label">Email</td>
            <td>{{ $registration->email }}</td>
        </tr>
        <tr>
            <td class="label">No. HP</td>
            <td>{{ $registration->no_hp }}</td>
        </tr>
        <tr>
            <td class="label">Kabupaten</td>
            <td>{{ $registration->program->kabupaten->nama }}</td>
        </tr>
        <tr>
            <td class="label">Program / Jalur</td>
            <td><strong>{{ $registration->program->nama }}</strong></td>
        </tr>
        <tr>
            <td class="label">Tanggal Daftar</td>
            <td>{{ $registration->created_at->format('d F Y, H:i') }} WIT</td>
        </tr>
        <tr>
            <td class="label">Status Saat Ini</td>
            <td>
                @if($registration->status == 'pending')
                    <span class="status-badge status-pending">PENDING</span>
                @elseif($registration->status == 'diterima')
                    <span class="status-badge status-diterima">DITERIMA</span>
                @else
                    <span class="status-badge status-ditolak">DITOLAK</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- Catatan Penting -->
    <div class="note-box">
        <strong>Penting:</strong> Simpan bukti pendaftaran ini dengan baik. Kode registrasi di atas digunakan untuk mengecek status kelulusan secara berkala melalui website yayasan. Dokumen ini dicetak secara otomatis oleh sistem dan sah tanpa memerlukan tanda tangan basah.
    </div>

    <!-- Footer -->
    <div class="footer">
        Dicetak pada {{ now()->format('d F Y, H:i') }} WIT<br>
        Sistem Informasi Pendaftaran Online LP3TKP SIKLOP
    </div>

</body>
</html>