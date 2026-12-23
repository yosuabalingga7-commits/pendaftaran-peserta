@extends('layouts.layout')

@section('content')
<!-- CDN Cropper.js untuk fitur Zoom & Crop Foto -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

<div class="p-4 md:p-6 bg-slate-50 min-h-full flex justify-center">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Profil Saya</h1>

        @if(session('success'))
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf @method('PUT')
            
            <div class="flex flex-col items-center mb-8">
                <div class="relative w-24 h-24 mb-4">
                    @if($user->foto_path)
                        <img src="{{ asset('storage/'.$user->foto_path) }}" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg" id="avatarPreview">
                    @else
                        <div class="w-24 h-24 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-black text-3xl shadow-lg" id="initialPreview">{{ substr($user->name, 0, 1) }}</div>
                        <img src="" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg hidden" id="avatarPreview">
                    @endif
                </div>
                
                <div class="w-full max-w-xs text-center">
                    <label class="block text-xs font-bold text-slate-500 mb-2">Ganti Foto Profil (Maks 2MB)</label>
                    <!-- Tombol Kustom untuk Memicu Input File -->
                    <button type="button" onclick="document.getElementById('fotoInput').click()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-semibold transition-all border border-slate-300 w-full shadow-sm flex items-center justify-center gap-2">
                        <i class="bi bi-camera-fill"></i> Pilih Foto Baru
                    </button>
                    <!-- Input File Asli (Disembunyikan) -->
                    <input type="file" name="foto" id="fotoInput" accept="image/*" class="hidden">
                </div>
            </div>

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Username (Tidak dapat diubah)</label>
                    <input type="text" value="{{ $user->username }}" class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed" disabled>
                </div>
                
                <!-- NO HP VALIDASI KETAT -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" maxlength="15" pattern="^(08[0-9]{8,11}|\+62[0-9]{9,12})$" title="Gunakan format 08... (10-13 digit) atau +62... (12-15 karakter)" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500">
                    <p class="text-[10px] text-slate-500 mt-1">Contoh: 081234567890 atau +6281234567890.</p>
                </div>

                <!-- PASSWORD VALIDASI -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Ganti Password (Opsional)</label>
                    <div class="relative">
                        <input type="password" name="password" id="profile_password" placeholder="Kosongkan jika tidak ingin ganti password" minlength="8" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W]).{8,}" title="Minimal 8 karakter, kombinasi huruf besar, huruf kecil, angka, dan simbol" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 pr-10">
                        <button type="button" onclick="togglePassword('profile_password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                            <i class="bi bi-eye" id="icon_profile_password"></i>
                        </button>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-1">Min. 8 karakter, kombinasi huruf besar, huruf kecil, angka, & simbol (misal: Admin@123).</p>
                </div>
            </div>

            <!-- TOMBOL AKSI (BATAL & SIMPAN) -->
            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('admin.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-6 py-3 rounded-xl font-bold transition-all flex items-center gap-2">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/30 flex items-center gap-2">
                    <i class="bi bi-save-fill"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL UNTUK CROP FOTO -->
<dialog id="cropModal" class="bg-transparent p-0 m-auto backdrop:bg-slate-900/70 backdrop:backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl w-[90vw] max-w-md overflow-hidden flex flex-col">
        <div class="px-4 py-3 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <h3 class="font-bold text-slate-800">Sesuaikan Foto</h3>
            <button type="button" onclick="closeCropModal()" class="text-slate-400 hover:text-red-500"><i class="bi bi-x-lg"></i></button>
        </div>
        
        <!-- Area Gambar untuk Crop -->
        <div class="w-full h-[300px] bg-slate-800 relative overflow-hidden">
            <img id="imageToCrop" class="max-w-full block" src="">
        </div>

        <div class="p-4 flex justify-between items-center bg-white border-t border-slate-100">
            <p class="text-xs text-slate-500">Geser & Zoom untuk mengatur foto.</p>
            <button type="button" onclick="applyCrop()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl font-bold text-sm shadow-md transition-colors">
                Terapkan
            </button>
        </div>
    </div>
</dialog>

@push('scripts')
<script>
    // FUNGSI TOGGLE PASSWORD
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById('icon_' + inputId);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    // ==========================================
    // LOGIKA CROPPER JS (ZOOM & CROP FOTO)
    // ==========================================
    let cropper;
    const fotoInput = document.getElementById('fotoInput');
    const imageToCrop = document.getElementById('imageToCrop');
    const cropModal = document.getElementById('cropModal');

    fotoInput.addEventListener('change', function (e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            const file = files[0];
            const reader = new FileReader();
            
            reader.onload = function (event) {
                cropModal.showModal();
                imageToCrop.src = event.target.result;
                
                // Inisialisasi Cropper.js (Rasio 1:1 untuk foto profil)
                if (cropper) cropper.destroy();
                cropper = new Cropper(imageToCrop, {
                    aspectRatio: 1, 
                    viewMode: 1,    
                    dragMode: 'move',
                    autoCropArea: 1,
                    restore: false,
                    guides: false,
                    center: false,
                    highlight: false,
                    cropBoxMovable: false,
                    cropBoxResizable: false,
                    toggleDragModeOnDblclick: false,
                });
            };
            reader.readAsDataURL(file);
        }
    });

    function closeCropModal() {
        cropModal.close();
        if (cropper) cropper.destroy();
        fotoInput.value = ''; // Reset input jika batal
    }

    function applyCrop() {
        if (!cropper) return;

        // Dapatkan hasil crop berupa canvas
        const canvas = cropper.getCroppedCanvas({
            width: 400, 
            height: 400,
        });

        // Konversi canvas ke file (Blob) lalu masukkan kembali ke input asli
        canvas.toBlob(function (blob) {
            const file = new File([blob], "profile_cropped.jpg", { type: "image/jpeg" });
            
            // Gunakan DataTransfer untuk memasukkan file baru ke dalam <input type="file">
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            fotoInput.files = dataTransfer.files;

            // Tampilkan pratinjau di form segera setelah crop
            const previewUrl = URL.createObjectURL(blob);
            const previewImg = document.getElementById('avatarPreview');
            const initialPreview = document.getElementById('initialPreview');
            
            if(previewImg) {
                previewImg.src = previewUrl;
                previewImg.classList.remove('hidden');
            }
            if(initialPreview) {
                initialPreview.classList.add('hidden');
            }

            // Tutup modal
            closeCropModal();
        }, 'image/jpeg', 0.9); // Kualitas 90%
    }
</script>
@endpush
@endsection