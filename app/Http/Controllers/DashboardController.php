<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $stats = [
                ['label' => 'Total alat', 'value' => Item::count(), 'hint' => 'Seluruh alat terdaftar', 'tone' => 'blue'],
                ['label' => 'Tersedia sekarang', 'value' => Item::all()->sum(fn (Item $item) => $item->available_stock), 'hint' => 'Unit siap dipinjam', 'tone' => 'green'],
                ['label' => 'Menunggu persetujuan', 'value' => Loan::where('status', Loan::STATUS_PENDING)->count(), 'hint' => 'Pengajuan masuk', 'tone' => 'amber'],
                ['label' => 'Sedang dipinjam', 'value' => Loan::where('status', Loan::STATUS_APPROVED)->count(), 'hint' => 'Alat dalam penggunaan', 'tone' => 'violet'],
            ];

            return Inertia::render('Dashboard', [
                'role' => 'admin',
                'stats' => $stats,
                'pendingLoans' => Loan::with(['user', 'item'])
                    ->where('status', Loan::STATUS_PENDING)
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(fn (Loan $loan) => $loan->toUiArray()),
                'recentLoans' => Loan::with(['user', 'item'])
                    ->latest()
                    ->take(6)
                    ->get()
                    ->map(fn (Loan $loan) => $loan->toUiArray()),
            ]);
        }

        $myLoans = Loan::where('user_id', $user->id);

        $stats = [
            ['label' => 'Alat tersedia', 'value' => Item::all()->sum(fn (Item $item) => $item->available_stock), 'hint' => 'Unit siap dipinjam', 'tone' => 'green'],
            ['label' => 'Pengajuan aktif', 'value' => (clone $myLoans)->whereIn('status', [Loan::STATUS_PENDING, Loan::STATUS_APPROVED])->count(), 'hint' => 'Menunggu / sedang dipinjam', 'tone' => 'amber'],
            ['label' => 'Selesai', 'value' => (clone $myLoans)->whereIn('status', [Loan::STATUS_RETURNED, Loan::STATUS_REJECTED])->count(), 'hint' => 'Dikembalikan / ditolak', 'tone' => 'blue'],
            ['label' => 'Total pengajuan', 'value' => (clone $myLoans)->count(), 'hint' => 'Seluruh riwayat Anda', 'tone' => 'violet'],
        ];

        return Inertia::render('Dashboard', [
            'role' => 'mahasiswa',
            'stats' => $stats,
            'availableItems' => Item::all()
                ->filter(fn (Item $item) => $item->available_stock > 0)
                ->take(4)
                ->map(fn (Item $item) => $item->toUiArray())
                ->values(),
            'recentLoans' => Loan::with(['user', 'item'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(6)
                ->get()
                ->map(fn (Loan $loan) => $loan->toUiArray()),
        ]);
    }
}
