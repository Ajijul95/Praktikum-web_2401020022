<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BukuController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $filter = $request->validate([
                'cari' => ['nullable', 'string', 'max:100'],
                'kategori_id' => ['bail', 'nullable', 'integer', 'exists:kategoris,id'],
            ], [
                'cari.string' => 'Kata pencarian harus berupa teks.',
                'cari.max' => 'Kata pencarian maksimal 100 karakter.',
                'kategori_id.integer' => 'Pilihan kategori tidak valid.',
                'kategori_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            ]);
        } catch (ValidationException $error) {
            throw $error->redirectTo(route('buku.index'));
        }
        $cari = trim((string) ($filter['cari'] ?? ''));
        $kategoriId = $filter['kategori_id'] ?? null;

        $bukus = Buku::with('kategori')
            ->when($cari !== '', fn ($query) => $query->where('judul', 'like', '%'.$cari.'%'))
            ->when($kategoriId !== null, function ($query) use ($kategoriId): void {
                $query->where('kategori_id', $kategoriId);
            })
            ->orderBy('kode')
            ->get();
        $kategoris = Kategori::orderBy('nama')->get();

        return view('buku.index', compact(
            'bukus',
            'cari',
            'kategoriId',
            'kategoris'
        ));
    }

    public function create(): View
    {
        return view('buku.form', [
            'buku' => new Buku,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:10', 'unique:bukus,kode'],
            'judul' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ], [
            'kode.unique' => 'Kode buku sudah digunakan.',
        ]);

        Buku::create($data);

        return redirect()->route('buku.index')->with('status', 'Buku ditambahkan.');
    }

    public function edit(Buku $buku): View
    {
        return view('buku.form', [
            'buku' => $buku,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:10',
                Rule::unique('bukus', 'kode')->ignore($buku->id),
            ],
            'judul' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ], [
            'kode.unique' => 'Kode buku sudah digunakan.',
        ]);

        $buku->update($data);

        return redirect()->route('buku.index')->with('status', 'Buku diperbarui.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        $buku->delete();

        return redirect()->route('buku.index')->with('status', 'Buku dihapus.');
    }
}
