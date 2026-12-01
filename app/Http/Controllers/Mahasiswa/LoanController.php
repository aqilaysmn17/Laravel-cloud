<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LoanController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Mahasiswa/Loans/Index', [
            'loans' => Loan::with(['user', 'item'])
                ->where('user_id', auth()->id())
                ->latest()
                ->get()
                ->map(fn (Loan $loan) => $loan->toUiArray()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after:tanggal_pinjam'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:9999'],
            'keperluan' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'tanggal_kembali.after' => 'Tanggal kembali harus setelah tanggal pinjam.',
            'jumlah.min' => 'Jumlah minimal satu unit.',
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($item->kondisi === Item::KONDISI_RUSAK) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Alat dalam kondisi rusak dan tidak dapat dipinjam.']);

            return back();
        }

        $available = $item->availableFor($validated['tanggal_pinjam'], $validated['tanggal_kembali']);

        if ($available < $validated['jumlah']) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => "Stok tidak mencukupi. Tersedia {$available} unit untuk tanggal tersebut.",
            ]);

            return back();
        }

        Loan::create([
            ...$validated,
            'user_id' => auth()->id(),
            'status' => Loan::STATUS_PENDING,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan admin.',
        ]);

        return back();
    }

    public function destroy(Loan $loan): RedirectResponse
    {
        if ($loan->user_id !== auth()->id() || $loan->status !== Loan::STATUS_PENDING) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Pengajuan tidak dapat dibatalkan.',
            ]);

            return back();
        }

        $loan->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pengajuan dibatalkan.']);

        return back();
    }
}
