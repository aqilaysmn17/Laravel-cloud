<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $kode
 * @property string $nama
 * @property string $kategori
 * @property string|null $deskripsi
 * @property int $stok
 * @property string $kondisi
 * @property string|null $lokasi
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
#[Fillable(['kode', 'nama', 'kategori', 'deskripsi', 'stok', 'kondisi', 'lokasi'])]
class Item extends Model
{
    use HasFactory;

    public const KONDISI_BAIK = 'baik';

    public const KONDISI_RUSAK_RINGAN = 'rusak ringan';

    public const KONDISI_RUSAK = 'rusak';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stok' => 'integer',
        ];
    }

    /**
     * All loan requests that reference this item.
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Loans that currently reserve the item.
     */
    public function activeLoans(): HasMany
    {
        return $this->loans()->where('status', Loan::STATUS_APPROVED);
    }

    /**
     * Number of units that are not currently borrowed (without date filtering).
     */
    protected function availableStock(): Attribute
    {
        return Attribute::get(function (): int {
            $borrowed = $this->activeLoans()->sum('jumlah');

            return max(0, $this->stok - (int) $borrowed);
        });
    }

    /**
     * Number of units free for the requested date range.
     */
    public function availableFor(string $startDate, string $endDate): int
    {
        $borrowed = $this->activeLoans()
            ->where('tanggal_pinjam', '<=', $endDate)
            ->where('tanggal_kembali', '>=', $startDate)
            ->sum('jumlah');

        return max(0, $this->stok - (int) $borrowed);
    }

    /**
     * Item payload sent to the Vue pages.
     *
     * @return array<string, mixed>
     */
    public function toUiArray(): array
    {
        return [
            ...$this->toArray(),
            'available_stock' => $this->available_stock,
        ];
    }
}
