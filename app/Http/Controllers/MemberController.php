<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::orderBy('id');

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->string('tingkat'));
        }

        if ($request->filled('q')) {
            $search = '%' . $request->string('q') . '%';
            $query->where('nama', 'like', $search);
        }

        $data = $query->paginate(15)->withQueryString();

        return view('member.index', compact('data'));
    }

    public function create()
    {
        return view('member.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'email' => 'nullable|email|max:120',
            'telepon' => 'nullable|string|max:30',
            'tingkat' => 'required|in:Basic,Gold,VIP',
            'aktif_sejak' => 'required|integer|min:2000|max:2100',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        Member::create($validated);

        return redirect()->route('member.index')
            ->with('success', 'Data member berhasil ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('member.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'email' => 'nullable|email|max:120',
            'telepon' => 'nullable|string|max:30',
            'tingkat' => 'required|in:Basic,Gold,VIP',
            'aktif_sejak' => 'required|integer|min:2000|max:2100',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $member->update($validated);

        return redirect()->route('member.index')
            ->with('success', 'Data member berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('member.index')
            ->with('success', 'Data member berhasil dihapus.');
    }
}
