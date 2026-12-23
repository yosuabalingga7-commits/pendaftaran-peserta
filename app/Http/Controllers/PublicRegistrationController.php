<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Kabupaten;
use App\Models\Program;
use App\Models\Registration;
use App\Services\RegistrationCodeGenerator;
use App\Mail\RegistrationSuccessMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PublicRegistrationController extends Controller
{
    public function index()
    {
        $kabupatens = Kabupaten::active()
            ->with(['programs' => fn ($q) => $q->open()->orderBy('nama')])
            ->orderBy('nama')
            ->get();

        return view('public.index', compact('kabupatens'));
    }

    public function create(Request $request)
    {
        $kabupatens = Kabupaten::active()->orderBy('nama')->get();
        $programs   = Program::open()->with('kabupaten')->orderBy('nama')->get();
        
        if ($request->has('program_id')) {
            $selectedProgram = Program::find($request->program_id);
            if ($selectedProgram && now()->lt($selectedProgram->tanggal_mulai)) {
                // PERBAIKAN: Format tanggal disesuaikan ke bahasa Indonesia
                return redirect()->route('public.index')->with('error', 'Pendaftaran untuk program ini belum dibuka. Silakan kembali pada tanggal ' . $selectedProgram->tanggal_mulai->translatedFormat('d F Y') . '.');
            }
        }

        $selectedProgramId = $request->query('program_id');

        return view('public.create', compact('kabupatens', 'programs', 'selectedProgramId'));
    }

    public function store(StoreRegistrationRequest $request, RegistrationCodeGenerator $codeGenerator)
    {
        $validated = $request->validated();

        $program = Program::with('kabupaten')->findOrFail($validated['program_id']);

        if (! $program->is_active) {
            return back()->withInput()->with('error', 'Maaf, program ini sedang tidak aktif.');
        }

        if (now()->lt($program->tanggal_mulai)) {
            // PERBAIKAN: Format tanggal disesuaikan ke bahasa Indonesia
            return back()->withInput()->with('error', 'Pendaftaran untuk program ini belum dibuka. Silakan kembali pada tanggal ' . $program->tanggal_mulai->translatedFormat('d F Y') . '.');
        }

        if (now()->gt($program->tanggal_selesai)) {
            return back()->withInput()->with('error', 'Maaf, pendaftaran untuk program ini sudah ditutup.');
        }

        if (Registration::where('program_id', $program->id)->where('nik', $validated['nik'])->exists()) {
            return back()->withInput()->with('error', 'NIK Anda sudah terdaftar pada program ini.');
        }

        // ==========================================
        // PENGUATAN KEAMANAN FILE UPLOAD
        // ==========================================
        $pasFotoExt  = $request->file('pas_foto')->getClientOriginalExtension();
        $ktpExt      = $request->file('ktp')->getClientOriginalExtension();
        $cvExt       = $request->file('cv')->getClientOriginalExtension();
        $ijazahExt   = $request->file('ijazah')->getClientOriginalExtension();
        
        $allowedImage = ['jpg', 'jpeg', 'png'];
        $allowedDocs  = ['pdf'];
        
        if (!in_array(strtolower($pasFotoExt), $allowedImage) || !in_array(strtolower($ktpExt), array_merge($allowedImage, $allowedDocs))) {
            return back()->withInput()->with('error', 'Format file tidak valid (Sistem menolak ekstensi berbahaya).');
        }

        $pasFotoName  = Str::uuid() . '.' . $pasFotoExt;
        $ktpName      = Str::uuid() . '.' . $ktpExt;
        $cvName       = Str::uuid() . '.' . $cvExt;
        $ijazahName   = Str::uuid() . '.' . $ijazahExt;
        
        $portofolioName = null;
        if ($request->hasFile('portofolio')) {
            $portofolioExt = $request->file('portofolio')->getClientOriginalExtension();
            $allowedPorto = ['pdf', 'zip'];
            if (!in_array(strtolower($portofolioExt), $allowedPorto)) {
                return back()->withInput()->with('error', 'Format Portofolio tidak valid.');
            }
            $portofolioName = Str::uuid() . '.' . $portofolioExt;
        }

        DB::transaction(function () use ($request, $validated, $program, $codeGenerator, $pasFotoName, $ktpName, $cvName, $ijazahName, $portofolioName) {
            
            $basePath = storage_path('app/public');
            $folders = ['pas_foto', 'ktp', 'cv', 'ijazah', 'portofolio'];
            
            foreach ($folders as $folder) {
                if (!file_exists($basePath . '/' . $folder)) {
                    mkdir($basePath . '/' . $folder, 0777, true);
                }
            }

            $request->file('pas_foto')->move($basePath . '/pas_foto', $pasFotoName);
            $request->file('ktp')->move($basePath . '/ktp', $ktpName);
            $request->file('cv')->move($basePath . '/cv', $cvName);
            $request->file('ijazah')->move($basePath . '/ijazah', $ijazahName);
            
            if ($portofolioName) {
                $request->file('portofolio')->move($basePath . '/portofolio', $portofolioName);
            }

            Registration::create([
                'kode_registrasi'     => $codeGenerator->generate($program),
                'program_id'          => $program->id,
                'nama_lengkap'        => $validated['nama_lengkap'],
                'nik'                 => $validated['nik'],
                'email'               => $validated['email'],
                'no_hp'               => $validated['no_hp'],
                'jenis_kelamin'       => $validated['jenis_kelamin'],
                'tanggal_lahir'       => $validated['tanggal_lahir'],
                'alamat'              => $validated['alamat'],
                'pendidikan_terakhir' => $validated['pendidikan_terakhir'],
                'pas_foto_path'       => 'pas_foto/' . $pasFotoName,
                'ktp_path'            => 'ktp/' . $ktpName,
                'cv_path'             => 'cv/' . $cvName,
                'ijazah_path'         => 'ijazah/' . $ijazahName,
                'portofolio_path'     => $portofolioName ? 'portofolio/' . $portofolioName : null,
                'status'              => 'pending',
            ]);
        });

        $registration = Registration::with('program.kabupaten')->where('nik', $validated['nik'])->where('program_id', $program->id)->firstOrFail();

        try {
            Mail::to($registration->email)->send(new RegistrationSuccessMail($registration));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email konfirmasi ke ' . $registration->email . ': ' . $e->getMessage());
        }

        return redirect()->route('public.success', $registration->kode_registrasi)
            ->with('success', 'Pendaftaran berhasil! Email konfirmasi telah dikirim.');
    }

    public function success(string $kode)
    {
        $registration = Registration::with('program.kabupaten')->where('kode_registrasi', $kode)->firstOrFail();
        return view('public.success', compact('registration'));
    }

    public function downloadPdf(string $kode)
    {
        $registration = Registration::with('program.kabupaten')->where('kode_registrasi', $kode)->firstOrFail();
        $pdf = Pdf::loadView('pdf.bukti-pendaftaran', compact('registration'))->setPaper('A4', 'portrait');
        return $pdf->download("Bukti-Pendaftaran-{$registration->kode_registrasi}.pdf");
    }

    public function checkStatus(Request $request)
    {
        $keyword = $request->keyword;
        $registration = null;

        if ($request->filled('keyword')) {
            $request->validate([
                'keyword' => ['required', 'string', 'max:30']
            ], [
                'keyword.required' => 'Masukkan Kode Pendaftaran atau NIK Anda.'
            ]);

            $registration = Registration::with('program.kabupaten')
                ->where('kode_registrasi', $keyword)
                ->orWhere('nik', $keyword)
                ->latest()
                ->first();
        }

        return view('public.check-status', compact('registration', 'keyword'));
    }

    public function edit($kode)
    {
        $registration = Registration::with('program.kabupaten')->where('kode_registrasi', $kode)->firstOrFail();

        if ($registration->status !== 'ditolak') {
            return redirect()->route('public.check-status', ['keyword' => $kode])
                ->with('error', 'Pendaftaran Anda tidak dapat diperbaiki karena statusnya bukan "Ditolak".');
        }

        $kabupatens = Kabupaten::active()->orderBy('nama')->get();
        $programs   = Program::open()->with('kabupaten')->orderBy('nama')->get();
        
        return view('public.create', compact('kabupatens', 'programs', 'registration'));
    }

    public function update(StoreRegistrationRequest $request, $kode)
    {
        $registration = Registration::where('kode_registrasi', $kode)->firstOrFail();

        if ($registration->status !== 'ditolak') {
            abort(403, 'Akses Ilegal.');
        }

        $validated = $request->validated();
        $basePath = storage_path('app/public');

        DB::transaction(function () use ($request, $validated, $registration, $basePath) {
            
            $registration->nama_lengkap        = $validated['nama_lengkap'];
            $registration->nik                 = $validated['nik'];
            $registration->email               = $validated['email'];
            $registration->no_hp               = $validated['no_hp'];
            $registration->jenis_kelamin       = $validated['jenis_kelamin'];
            $registration->tanggal_lahir       = $validated['tanggal_lahir'];
            $registration->alamat              = $validated['alamat'];
            $registration->pendidikan_terakhir = $validated['pendidikan_terakhir'];

            if ($request->hasFile('pas_foto')) {
                if ($registration->pas_foto_path && file_exists($basePath . '/' . $registration->pas_foto_path)) {
                    unlink($basePath . '/' . $registration->pas_foto_path);
                }
                $filename = Str::uuid() . '.' . $request->file('pas_foto')->getClientOriginalExtension();
                $request->file('pas_foto')->move($basePath . '/pas_foto', $filename);
                $registration->pas_foto_path = 'pas_foto/' . $filename;
            }

            if ($request->hasFile('ktp')) {
                if ($registration->ktp_path && file_exists($basePath . '/' . $registration->ktp_path)) {
                    unlink($basePath . '/' . $registration->ktp_path);
                }
                $filename = Str::uuid() . '.' . $request->file('ktp')->getClientOriginalExtension();
                $request->file('ktp')->move($basePath . '/ktp', $filename);
                $registration->ktp_path = 'ktp/' . $filename;
            }

            if ($request->hasFile('cv')) {
                if ($registration->cv_path && file_exists($basePath . '/' . $registration->cv_path)) {
                    unlink($basePath . '/' . $registration->cv_path);
                }
                $filename = Str::uuid() . '.' . $request->file('cv')->getClientOriginalExtension();
                $request->file('cv')->move($basePath . '/cv', $filename);
                $registration->cv_path = 'cv/' . $filename;
            }

            if ($request->hasFile('ijazah')) {
                if ($registration->ijazah_path && file_exists($basePath . '/' . $registration->ijazah_path)) {
                    unlink($basePath . '/' . $registration->ijazah_path);
                }
                $filename = Str::uuid() . '.' . $request->file('ijazah')->getClientOriginalExtension();
                $request->file('ijazah')->move($basePath . '/ijazah', $filename);
                $registration->ijazah_path = 'ijazah/' . $filename;
            }

            if ($request->hasFile('portofolio')) {
                if ($registration->portofolio_path && file_exists($basePath . '/' . $registration->portofolio_path)) {
                    unlink($basePath . '/' . $registration->portofolio_path);
                }
                $filename = Str::uuid() . '.' . $request->file('portofolio')->getClientOriginalExtension();
                $request->file('portofolio')->move($basePath . '/portofolio', $filename);
                $registration->portofolio_path = 'portofolio/' . $filename;
            }

            $registration->status        = 'pending';
            $registration->catatan_admin = null;
            $registration->verified_at   = null;
            $registration->verified_by   = null;
            $registration->save();
        });

        return redirect()->route('public.success', $registration->kode_registrasi)
            ->with('success', 'Data pendaftaran berhasil diperbaiki! Berkas Anda akan diverifikasi ulang oleh Admin.');
    }
}