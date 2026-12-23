<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Cek apakah ini proses update (perbaikan) atau pendaftaran baru
        $isUpdate = $this->routeIs('public.update');
        
        // Jika update, file tidak wajib diisi (nullable). Jika baru, wajib (required).
        $fileRule = $isUpdate ? 'nullable' : 'required';

        // Aturan NIK: Unik per program. Jika update, abaikan NIK milik sendiri.
        $nikRule = Rule::unique('registrations')->where(function ($query) {
            return $query->where('program_id', $this->program_id);
        });
        
        if ($isUpdate) {
            $nikRule->ignore($this->route('kode'), 'kode_registrasi');
        }

        return [
            'program_id'          => ['required', 'integer', 'exists:programs,id'],
            'nama_lengkap'        => ['required', 'string', 'max:150', 'regex:/^[a-zA-Z\s\.\,\']+$/'],
            'nik'                 => ['required', 'digits:16', 'numeric', $nikRule],
            'email'               => ['required', 'email:rfc,dns', 'max:100'],
            'no_hp'               => ['required', 'string', 'regex:/^(\+62|62|0)[0-9]{9,13}$/'],
            'jenis_kelamin'       => ['required', 'in:L,P'],
            'tanggal_lahir'       => ['required', 'date', 'before:today', 'after:1940-01-01'],
            'alamat'              => ['required', 'string', 'max:1000'],
            'pendidikan_terakhir' => ['required', 'string', 'in:SMA/SMK,D3,S1,S2,S3'],

            'pas_foto'        => [$fileRule, 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'ktp'             => [$fileRule, 'file', 'mimes:jpeg,jpg,png,pdf', 'max:2048'],
            'cv'              => [$fileRule, 'file', 'mimes:pdf', 'max:5120'],
            'ijazah'          => [$fileRule, 'file', 'mimes:pdf', 'max:5120'],
            'portofolio'      => ['nullable', 'file', 'mimes:pdf,zip', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'program_id.required'          => 'Program pendaftaran wajib dipilih.',
            'program_id.exists'            => 'Program yang dipilih tidak valid.',
            'nama_lengkap.required'        => 'Nama lengkap wajib diisi.',
            'nama_lengkap.regex'           => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
            'nama_lengkap.max'             => 'Nama lengkap maksimal 150 karakter.',
            'nik.required'                 => 'NIK wajib diisi.',
            'nik.digits'                   => 'NIK harus terdiri dari 16 digit angka.',
            'nik.numeric'                  => 'NIK hanya boleh berisi angka.',
            'nik.unique'                   => 'NIK ini sudah terdaftar pada program ini.',
            'email.required'               => 'Alamat email wajib diisi.',
            'email.email'                  => 'Format alamat email tidak valid.',
            'no_hp.required'               => 'Nomor HP wajib diisi.',
            'no_hp.regex'                  => 'Format nomor HP tidak valid. Contoh: 08123456789.',
            'jenis_kelamin.required'       => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'             => 'Jenis kelamin tidak valid.',
            'tanggal_lahir.required'       => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before'         => 'Tanggal lahir harus sebelum hari ini.',
            'tanggal_lahir.after'          => 'Tanggal lahir tidak valid.',
            'alamat.required'              => 'Alamat wajib diisi.',
            'pendidikan_terakhir.required' => 'Pendidikan terakhir wajib dipilih.',
            'pendidikan_terakhir.in'       => 'Pilihan pendidikan terakhir tidak valid.',
            
            'pas_foto.required'            => 'Pas foto wajib diunggah.',
            'pas_foto.image'               => 'Pas foto harus berupa gambar.',
            'pas_foto.mimes'               => 'Pas foto harus berformat JPG atau PNG.',
            'pas_foto.max'                 => 'Ukuran pas foto maksimal 2 MB.',
            
            'ktp.required'                 => 'Scan KTP wajib diunggah.',
            'ktp.mimes'                    => 'KTP harus berformat JPG, PNG, atau PDF.',
            'ktp.max'                      => 'Ukuran KTP maksimal 2 MB.',
            
            'cv.required'                  => 'File CV wajib diunggah.',
            'cv.mimes'                     => 'CV harus berformat PDF.',
            'cv.max'                       => 'Ukuran CV maksimal 5 MB.',
            
            'ijazah.required'              => 'File Ijazah wajib diunggah.',
            'ijazah.mimes'                 => 'Ijazah harus berformat PDF.',
            'ijazah.max'                   => 'Ukuran Ijazah maksimal 5 MB.',
            
            'portofolio.mimes'             => 'Portofolio harus berformat PDF atau ZIP.',
            'portofolio.max'               => 'Ukuran Portofolio maksimal 10 MB.',
        ];
    }
}