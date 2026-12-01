<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ItemController extends Controller
{
    /**
     * @return array<string, mixed>
     */
    private function rules(?Item $item = null): array
    {
        return [
            'kode' => ['required', 'string', 'max:50', Rule::unique('items', 'kode')->ignore($item)],
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'stok' => ['required', 'integer', 'min:0', 'max:9999'],
            'kondisi' => ['required', Rule::in([Item::KONDISI_BAIK, Item::KONDISI_RUSAK_RINGAN, Item::KONDISI_RUSAK])],
            'lokasi' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function index(): Response
    {
        return Inertia::render('Admin/Items/Index', [
            'items' => Item::latest()->get()->map(fn (Item $item) => $item->toUiArray()),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Items/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        Item::create($request->validate($this->rules()));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Alat berhasil ditambahkan.']);

        return to_route('admin.items.index');
    }

    public function edit(Item $item): Response
    {
        return Inertia::render('Admin/Items/Edit', [
            'item' => $item->toUiArray(),
        ]);
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $item->update($request->validate($this->rules($item)));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Data alat berhasil diperbarui.']);

        return to_route('admin.items.index');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->loans()->exists()) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Alat tidak dapat dihapus karena memiliki riwayat peminjaman.',
            ]);

            return back();
        }

        $item->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Alat berhasil dihapus.']);

        return back();
    }
}
