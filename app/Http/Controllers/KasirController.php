<?php

namespace App\Http\Controllers;

use App\Http\Requests\KasirRequest;
use App\Models\Kasir;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(): View
    {
        $search = request('search');

        return view('kasir.index', [
            'kasirs' => Kasir::query()
                ->when($search, fn ($query) => $query->where('nama_kasir', 'like', "%{$search}%"))
                ->latest('id_kasir')
                ->paginate(10)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('kasir.create', ['kasir' => new Kasir()]);
    }

    public function store(KasirRequest $request): RedirectResponse
    {
        Kasir::query()->create($request->validated());

        return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil ditambahkan.');
    }

    public function edit(Kasir $kasir): View
    {
        return view('kasir.edit', compact('kasir'));
    }

    public function update(KasirRequest $request, Kasir $kasir): RedirectResponse
    {
        $kasir->update($request->validated());

        return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil diperbarui.');
    }

    public function destroy(Kasir $kasir): RedirectResponse
    {
        $kasir->delete();

        return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil dihapus.');
    }
}
