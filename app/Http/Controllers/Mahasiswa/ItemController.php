<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ItemController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();
        $kategori = $request->string('kategori')->trim()->toString();

        $query = Item::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        return Inertia::render('Mahasiswa/Items/Index', [
            'items' => $query->latest()->get()->map(fn (Item $item) => $item->toUiArray()),
            'categories' => Item::query()->distinct()->orderBy('kategori')->pluck('kategori'),
            'filters' => [
                'search' => $search,
                'kategori' => $kategori,
            ],
        ]);
    }
}
