<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $item_id
 * @property \Illuminate\Support\Carbon $tanggal_pinjam
 * @property \Illuminate\Support\Carbon $tanggal_kembali
 * @property int $jumlah
 * @property string|null $keperluan
 * @property string $status
 * @property string|null $catatan_admin
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property \Illuminate\Support\Carbon|null $returned_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
#[Fillable([
    'user_id',
    'item_id',
    'tanggal_pinjam',
    'tanggal_kembali',
    'jumlah',
    'keperluan',
    'status',
    'catatan_admin',
    'approved_by',
    'approved_at',
    'returned_at',
])]
class Loan extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_RETURNED = 'returned';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
        self::STATUS_RETURNED,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date:Y-m-d',
            'tanggal_kembali' => 'date:Y-m-d',
            'jumlah' => 'integer',
            'approved_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Loan payload sent to the Vue pages.
     *
     * @return array<string, mixed>
     */
    public function toUiArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'item_id' => $this->item_id,
            'tanggal_pinjam' => $this->tanggal_pinjam->format('Y-m-d'),
            'tanggal_kembali' => $this->tanggal_kembali->format('Y-m-d'),
            'jumlah' => $this->jumlah,
            'keperluan' => $this->keperluan,
            'status' => $this->status,
            'catatan_admin' => $this->catatan_admin,
            'approved_at' => $this->approved_at?->toISOString(),
            'returned_at' => $this->returned_at?->toISOString(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            'user' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
                'email' => $this->user?->email,
            ],
            'item' => [
                'id' => $this->item?->id,
                'kode' => $this->item?->kode,
                'nama' => $this->item?->nama,
                'kategori' => $this->item?->kategori,
            ],
        ];
    }
}
