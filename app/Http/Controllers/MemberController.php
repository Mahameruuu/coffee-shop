<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberRequest;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        $search = request('search');

        return view('member.index', [
            'members' => Member::query()
                ->when($search, fn ($query) => $query->where('nama_member', 'like', "%{$search}%"))
                ->latest('id_member')
                ->paginate(10)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('member.create', ['member' => new Member()]);
    }

    public function store(MemberRequest $request): RedirectResponse
    {
        Member::query()->create($request->validated());

        return redirect()->route('member.index')->with('success', 'Data member berhasil ditambahkan.');
    }

    public function edit(Member $member): View
    {
        return view('member.edit', compact('member'));
    }

    public function update(MemberRequest $request, Member $member): RedirectResponse
    {
        $member->update($request->validated());

        return redirect()->route('member.index')->with('success', 'Data member berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $member->delete();

        return redirect()->route('member.index')->with('success', 'Data member berhasil dihapus.');
    }
}
