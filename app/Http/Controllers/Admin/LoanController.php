<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LoanController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->string('status')->toString();

        if (! in_array($status, Loan::STATUSES, true)) {
            $status = 'all';
        }

        $query = Loan::with(['user', 'item'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return Inertia::render('Admin/Loans/Index', [
            'loans' => $query->get()->map(fn (Loan $loan) => $loan->toUiArray()),
            'status' => $status,
            'counts' => [
                'all' => Loan::count(),
                'pending' => Loan::where('status', Loan::STATUS_PENDING)->count(),
                'approved' => Loan::where('status', Loan::STATUS_APPROVED)->count(),
                'returned' => Loan::where('status', Loan::STATUS_RETURNED)->count(),
                'rejected' => Loan::where('status', Loan::STATUS_REJECTED)->count(),
            ],
        ]);
    }

    public function approve(Loan $loan): RedirectResponse
    {
        if ($loan->status !== Loan::STATUS_PENDING) {
            return $this->flashError('Hanya pengajuan menunggu yang dapat disetujui.');
        }

        $start = $loan->tanggal_pinjam->toDateString();
        $end = $loan->tanggal_kembali->toDateString();

        if ($loan->item->availableFor($start, $end) < $loan->jumlah) {
            return $this->flashError('Stok alat tidak mencukupi untuk tanggal tersebut.');
        }

        $loan->update([
            'status' => Loan::STATUS_APPROVED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'catatan_admin' => null,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Peminjaman berhasil disetujui.']);

        return back();
    }

    public function reject(Request $request, Loan $loan): RedirectResponse
    {
        if ($loan->status !== Loan::STATUS_PENDING) {
            return $this->flashError('Hanya pengajuan menunggu yang dapat ditolak.');
        }

        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $loan->update([
            'status' => Loan::STATUS_REJECTED,
            'catatan_admin' => $validated['catatan_admin'] ?: 'Pengajuan ditolak oleh admin.',
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pengajuan ditolak.']);

        return back();
    }

    public function returnLoan(Loan $loan): RedirectResponse
    {
        if ($loan->status !== Loan::STATUS_APPROVED) {
            return $this->flashError('Hanya peminjaman yang sedang berjalan yang dapat dikembalikan.');
        }

        $loan->update([
            'status' => Loan::STATUS_RETURNED,
            'returned_at' => now(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Alat ditandai sudah dikembalikan.']);

        return back();
    }

    private function flashError(string $message): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'error', 'message' => $message]);

        return back();
    }
}
