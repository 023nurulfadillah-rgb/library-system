<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Menampilkan seluruh data pengguna
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        return view('users.index', [
            'users' => $users
        ]);
    }

    // Menampilkan formulir tambah pengguna
    public function create()
    {
        return view('users.create');
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,petugas',
        ]);

        User::create($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    // Menampilkan formulir edit pengguna
    public function edit(User $user)
    {
        return view('users.edit', [
            'user' => $user
        ]);
    }

    // Memperbarui data pengguna
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,petugas',
        ]);

        // Password tidak diganti jika kolom dikosongkan
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Mencegah admin mengubah role akunnya sendiri
        if ($user->id === auth()->id() && $data['role'] !== 'admin') {
            return back()
                ->withErrors(['role' => 'Role akun sendiri tidak dapat diubah menjadi Petugas.'])
                ->withInput();
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function destroy(User $user)
    {
        // Mencegah penghapusan akun sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Melindungi riwayat peminjaman
        if ($user->borrowings()->exists()) {
            return back()->with('error', 'Pengguna memiliki riwayat peminjaman dan tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
