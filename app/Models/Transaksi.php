<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    // ✅ Status constants (baru)
    const STATUS_PENDING       = 'pending';
    const STATUS_PAID          = 'paid';
    const STATUS_PROCESSING    = 'processing';
    const STATUS_SHIPPED       = 'shipped';
    const STATUS_COMPLETED     = 'completed';
    const STATUS_CANCELLED     = 'cancelled';
    const STATUS_EXPIRED       = 'expired';
    const STATUS_COD_PENDING   = 'cod_pending';
    const STATUS_REFUNDED      = 'refunded';

        protected $fillable = [
        // Field lama
        'uuid',
        'user_id',
        'total_harga',
        'metode_pembayaran',
        'nama_pembeli',
        'alamat',
        'nomor_wa',
        'status',
        'bukti_bayar',
        'resi',
        'notes',
        // Field Midtrans & Checkout baru
        'order_id',
        'ongkir',
        'snap_token',
        'payment_type',
        'paid_at',
        'stock_reduced',
        'catatan',
        // Field Lokasi & Kurir (TAMBAHKAN INI!)
        'province_id',
        'city_id',
        'city_name',
        'kurir',
        'layanan_kurir',
        'estimasi',
        'latitude',
        'longitude',
    ];

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected static function booted()
    {
        static::creating(function ($transaksi) {
            $transaksi->uuid = (string) \Illuminate\Support\Str::uuid();
        });
    }

    protected $casts = [
        'paid_at'       => 'datetime',
        'stock_reduced' => 'boolean',
    ];

    // ✅ Relasi lama (tidak diubah)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(TransaksiDetail::class);
    }

    // ✅ Method lama (tidak diubah)
    public function getStatusBadge()
    {
        $badges = [
            'pending'     => '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">Menunggu Pembayaran</span>',
            'paid'        => '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">Dibayar</span>',
            'processing'  => '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200">Diproses</span>',
            'shipped'     => '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">Dikirim</span>',
            'completed'   => '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-250">Selesai</span>',
            'cancelled'   => '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">Dibatalkan</span>',
            // ✅ Tambahan status baru
            'expired'     => '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-50 text-slate-600 border border-slate-200">Kedaluwarsa</span>',
            'cod_pending' => '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">COD - Menunggu</span>',
            'refunded'    => '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-800 border border-slate-300">Refund</span>',
        ];

        return $badges[$this->status] ?? '<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-50 text-slate-650 border border-slate-200">Unknown</span>';
    }

    // ✅ Helper baru
    public function isPaid(): bool
    {
        return in_array($this->status, [
            self::STATUS_PAID,
            self::STATUS_PROCESSING,
            self::STATUS_SHIPPED,
            self::STATUS_COMPLETED,
        ]);
    }

    public function isExpired(): bool
    {
        return $this->status === self::STATUS_EXPIRED;
    }

    public function isCOD(): bool
    {
        return $this->metode_pembayaran === 'COD';
    }
}