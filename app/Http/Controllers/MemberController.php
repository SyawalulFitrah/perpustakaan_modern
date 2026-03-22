<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // 1. TAMPILKAN DAFTAR ANGGOTA
    public function index()
    {
        $members = Member::latest()->get();
        return view('members.index', compact('members'));
    }

    // 2. TAMPILKAN FORM TAMBAH ANGGOTA
    public function create()
    {
        return view('members.create');
    }

    // 3. PROSES SIMPAN ANGGOTA BARU
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:members,nim|max:20',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'phone' => 'required|max:15',
            'address' => 'nullable|string',
        ]);

        Member::create($request->all());

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil didaftarkan!');
    }

    // 4. TAMPILKAN FORM EDIT ANGGOTA
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    // 5. PROSES UPDATE DATA ANGGOTA
    public function update(Request $request, Member $member)
    {
        $request->validate([
            'nim' => 'required|max:20|unique:members,nim,' . $member->id,
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'phone' => 'required|max:15',
            'address' => 'nullable|string',
        ]);

        $member->update($request->all());

        return redirect()->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    // 6. PROSES HAPUS ANGGOTA
    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus dari sistem!');
    }
}
