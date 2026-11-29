<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::orderBy('nama')->get();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        Member::create($this->validasi($request));

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Member $member)
    {
        $member->load('borrowings.details.book');

        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $member->update($this->validasi($request, $member));

        return redirect()
            ->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        if ($member->borrowings()->exists()) {
            return redirect()
                ->route('members.index')
                ->with('error', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    private function validasi(Request $request, ?Member $member = null): array
    {
        return $request->validate([
            'kode_anggota' => ['required', 'string', 'max:20', Rule::unique('members', 'kode_anggota')->ignore($member?->id)],
            'nama' => 'required|string|min:3|max:255',
            'telepon' => ['nullable', 'regex:/^[0-9]{8,15}$/'],
            'alamat' => 'nullable|string|max:500',
        ], [
            'kode_anggota.required' => 'Kode anggota wajib diisi.',
            'kode_anggota.max' => 'Kode anggota maksimal 20 karakter.',
            'kode_anggota.unique' => 'Kode anggota sudah dipakai.',
            'nama.required' => 'Nama anggota wajib diisi.',
            'nama.min' => 'Nama anggota minimal 3 karakter.',
            'nama.max' => 'Nama anggota maksimal 255 karakter.',
            'telepon.regex' => 'No. telepon harus berupa 8 sampai 15 digit angka.',
            'alamat.max' => 'Alamat maksimal 500 karakter.',
        ]);
    }
}