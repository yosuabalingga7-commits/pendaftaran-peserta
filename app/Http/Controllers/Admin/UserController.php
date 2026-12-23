<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password; // TAMBAHAN: Import Password Rule

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            // VALIDASI PASSWORD KETAT: Min 8, Huruf Besar, Huruf Kecil, Angka, Simbol
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols()],
            'role' => 'required|in:admin,pimpinan',
            // VALIDASI NO HP KETAT: 08 (10-13 digit) ATAU +62 (12-15 karakter)
            'no_hp' => ['nullable', 'string', 'regex:/^(08[0-9]{8,11}|\+62[0-9]{9,12})$/'],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.mixed' => 'Password harus mengandung huruf besar dan huruf kecil.',
            'password.numbers' => 'Password harus mengandung setidaknya satu angka.',
            'password.symbols' => 'Password harus mengandung setidaknya satu simbol (misal: @, #, $, dll).',
            'no_hp.regex' => 'Nomor HP tidak valid. Gunakan format 08... (10-13 digit) atau +62... (12-15 karakter).',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'no_hp' => $validated['no_hp'],
        ]);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,pimpinan',
            // VALIDASI NO HP KETAT
            'no_hp' => ['nullable', 'string', 'regex:/^(08[0-9]{8,11}|\+62[0-9]{9,12})$/'],
        ], [
            'no_hp.regex' => 'Nomor HP tidak valid. Gunakan format 08... (10-13 digit) atau +62... (12-15 karakter).',
        ]);

        $user->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'no_hp' => $validated['no_hp'],
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols()]
            ], [
                'password.min' => 'Password minimal 8 karakter.',
                'password.mixed' => 'Password harus mengandung huruf besar dan huruf kecil.',
                'password.numbers' => 'Password harus mengandung setidaknya satu angka.',
                'password.symbols' => 'Password harus mengandung setidaknya satu simbol.',
            ]);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->foto_path && Storage::disk('public')->exists($user->foto_path)) {
            Storage::disk('public')->delete($user->foto_path);
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

    // ==========================================
    // FITUR PROFIL (Untuk User yang sedang login)
    // ==========================================
    public function profile()
    {
        return view('admin.profile.index', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            // VALIDASI NO HP KETAT
            'no_hp' => ['nullable', 'string', 'regex:/^(08[0-9]{8,11}|\+62[0-9]{9,12})$/'],
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
        ], [
            'no_hp.regex' => 'Nomor HP tidak valid. Gunakan format 08... (10-13 digit) atau +62... (12-15 karakter).',
        ]);

        $user->name = $validated['name'];
        $user->no_hp = $validated['no_hp'];

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto_path && Storage::disk('public')->exists($user->foto_path)) {
                Storage::disk('public')->delete($user->foto_path);
            }
            // Simpan foto baru
            $path = $request->file('foto')->store('profile_photos', 'public');
            $user->foto_path = $path;
        }

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols()]
            ], [
                'password.min' => 'Password minimal 8 karakter.',
                'password.mixed' => 'Password harus mengandung huruf besar dan huruf kecil.',
                'password.numbers' => 'Password harus mengandung setidaknya satu angka.',
                'password.symbols' => 'Password harus mengandung setidaknya satu simbol.',
            ]);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}