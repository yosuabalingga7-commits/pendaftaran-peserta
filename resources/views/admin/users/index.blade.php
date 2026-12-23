@extends('layouts.layout')

@section('content')
<div class="p-4 md:p-6 bg-slate-50 min-h-full">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen User</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola akun Admin dan Pimpinan.</p>
        </div>
        <button onclick="document.getElementById('modalTambah').showModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-lg shadow-blue-500/30 flex items-center gap-2">
            <i class="bi bi-plus-lg"></i> Tambah User
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">{{ session('error') }}</div>
    @endif
    {{-- Menampilkan pesan error validasi --}}
    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="p-4">No</th>
                        <th class="p-4">Nama / Username</th>
                        <th class="p-4">No. HP</th>
                        <th class="p-4">Role</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $index => $user)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4 text-sm text-slate-600">{{ $index + 1 }}</td>
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                @if($user->foto_path)
                                    <img src="{{ asset('storage/'.$user->foto_path) }}" class="w-8 h-8 rounded-full object-cover">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">{{ substr($user->name, 0, 1) }}</div>
                                @endif
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $user->username }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 text-sm text-slate-600">{{ $user->no_hp ?? '-' }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-md text-xs font-bold {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <button onclick="editUser({{ $user }})" class="text-amber-500 hover:text-amber-700 p-2"><i class="bi bi-pencil-square"></i></button>
                            @if(Auth::id() !== $user->id)
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 p-2"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH -->
<dialog id="modalTambah" class="bg-transparent p-0 m-auto backdrop:bg-slate-900/60 backdrop:backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl w-[90vw] max-w-md p-6">
        <h3 class="font-bold text-lg mb-4">Tambah User Baru</h3>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-bold mb-1">Nama Lengkap</label><input type="text" name="name" required class="w-full px-3 py-2 border rounded-xl"></div>
                <div><label class="block text-sm font-bold mb-1">Username</label><input type="text" name="username" required class="w-full px-3 py-2 border rounded-xl"></div>
                
                <!-- PASSWORD DENGAN IKON MATA & VALIDASI KETAT -->
                <div>
                    <label class="block text-sm font-bold mb-1">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="add_password" required minlength="8" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W]).{8,}" title="Minimal 8 karakter, kombinasi huruf besar, huruf kecil, angka, dan simbol" class="w-full px-3 py-2 border rounded-xl pr-10">
                        <button type="button" onclick="togglePassword('add_password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                            <i class="bi bi-eye" id="icon_add_password"></i>
                        </button>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-1">Min. 8 karakter, kombinasi huruf besar, huruf kecil, angka, & simbol (misal: Admin@123).</p>
                </div>

                <!-- NO HP VALIDASI KETAT -->
                <div>
                    <label class="block text-sm font-bold mb-1">No HP</label>
                    <input type="text" name="no_hp" maxlength="15" pattern="^(08[0-9]{8,11}|\+62[0-9]{9,12})$" title="Gunakan format 08... (10-13 digit) atau +62... (12-15 karakter)" class="w-full px-3 py-2 border rounded-xl">
                    <p class="text-[10px] text-slate-500 mt-1">Contoh: 081234567890 atau +6281234567890.</p>
                </div>
                
                <div>
                    <label class="block text-sm font-bold mb-1">Role</label>
                    <select name="role" class="w-full px-3 py-2 border rounded-xl">
                        <option value="admin">Admin</option>
                        <option value="pimpinan">Pimpinan</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="document.getElementById('modalTambah').close()" class="px-4 py-2 bg-slate-100 rounded-xl font-bold">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl font-bold">Simpan</button>
            </div>
        </form>
    </div>
</dialog>

<!-- MODAL EDIT -->
<dialog id="modalEdit" class="bg-transparent p-0 m-auto backdrop:bg-slate-900/60 backdrop:backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl w-[90vw] max-w-md p-6">
        <h3 class="font-bold text-lg mb-4">Edit User</h3>
        <form id="formEdit" method="POST">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div><label class="block text-sm font-bold mb-1">Nama Lengkap</label><input type="text" name="name" id="edit_name" required class="w-full px-3 py-2 border rounded-xl"></div>
                <div><label class="block text-sm font-bold mb-1">Username</label><input type="text" name="username" id="edit_username" required class="w-full px-3 py-2 border rounded-xl"></div>
                
                <!-- PASSWORD EDIT -->
                <div>
                    <label class="block text-sm font-bold mb-1">Password (Opsional)</label>
                    <div class="relative">
                        <input type="password" name="password" id="edit_password" placeholder="Kosongkan jika tidak diubah" minlength="8" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W]).{8,}" title="Minimal 8 karakter, kombinasi huruf besar, huruf kecil, angka, dan simbol" class="w-full px-3 py-2 border rounded-xl pr-10">
                        <button type="button" onclick="togglePassword('edit_password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                            <i class="bi bi-eye" id="icon_edit_password"></i>
                        </button>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-1">Min. 8 karakter, kombinasi huruf besar, huruf kecil, angka, & simbol.</p>
                </div>

                <!-- NO HP EDIT -->
                <div>
                    <label class="block text-sm font-bold mb-1">No HP</label>
                    <input type="text" name="no_hp" id="edit_no_hp" maxlength="15" pattern="^(08[0-9]{8,11}|\+62[0-9]{9,12})$" title="Gunakan format 08... (10-13 digit) atau +62... (12-15 karakter)" class="w-full px-3 py-2 border rounded-xl">
                    <p class="text-[10px] text-slate-500 mt-1">Contoh: 081234567890 atau +6281234567890.</p>
                </div>
                
                <div>
                    <label class="block text-sm font-bold mb-1">Role</label>
                    <select name="role" id="edit_role" class="w-full px-3 py-2 border rounded-xl">
                        <option value="admin">Admin</option>
                        <option value="pimpinan">Pimpinan</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="document.getElementById('modalEdit').close()" class="px-4 py-2 bg-slate-100 rounded-xl font-bold">Batal</button>
                <button type="submit" class="px-4 py-2 bg-amber-500 text-white rounded-xl font-bold">Update</button>
            </div>
        </form>
    </div>
</dialog>

@push('scripts')
<script>
    function editUser(user) {
        document.getElementById('formEdit').action = `/admin/users/${user.id}`;
        document.getElementById('edit_name').value = user.name;
        document.getElementById('edit_username').value = user.username;
        document.getElementById('edit_no_hp').value = user.no_hp || '';
        document.getElementById('edit_role').value = user.role;
        document.getElementById('modalEdit').showModal();
    }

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
</script>
@endpush
@endsection