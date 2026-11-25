<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EwalletTransaction extends Model
{
    use HasFactory;

    /** The attributes that are mass assignable. */
    protected $guarded = [];

    /**
     * Define appends.
     */
    protected $appends = [
        'ewallet_belongs_name',
        'ewallet_belongs_unique_id',
        'ewallet_transaction_type',
        'total_items_price',
        'formatted_created_at',
    ];

    /** Relasi inverse one to many dengan Ewallet */
    public function ewallet()
    {
        return $this->belongsTo(Ewallet::class);
    }

    /**
     * Define has one relationship with ewallet transaction detail
     */
    public function ewalletTransactionDetail(): HasOne
    {
        return $this->hasOne(EwalletTransactionDetail::class);
    }

    /**
     * Define has many relationship with ewallet transaction item.
     */
    public function ewalletTransactionItems(): HasMany
    {
        return $this->hasMany(EwalletTransactionItem::class);
    }

    /** Mengambil nomimal transaksi + nomor berita transfer */
    public function getTotalAmountAttribute()
    {
        return $this->amount + $this->transfer_news_number;
    }

    /** Mengkonversi status ke alert */
    public function getStatusLabelAttribute()
    {
        if ($this->status == 'waiting') {
            return '<span class="tbr_label tbr_w-100px text-center tbr_label-warning">Menunggu</span>';
        }

        if ($this->status == 'valid') {
            return '<span class="tbr_label tbr_w-100px text-center tbr_label-success">Berhasil</span>';
        }

        if ($this->status == 'invalid') {
            return '<span class="tbr_label tbr_w-100px text-center tbr_label-danger">Gagal</span>';
        }

        if ($this->status == 'process') {
            return '<span class="tbr_label tbr_w-100px text-center tbr_label-primary">Diproses</span>';
        }

        return '';
    }

    /** Mengambil path icon detail transaksi berdasarkan status */
    public function getIconStatusPathAttribute()
    {
        if ($this->status == 'waiting') {
            return asset('assets/svg/icons/Icon-Status-Waiting.svg');
        }

        if ($this->status == 'valid') {
            return asset('assets/svg/icons/Icon-Status-Success.svg');
        }

        if ($this->status == 'invalid') {
            return asset('assets/svg/icons/Icon-Status-Failed.svg');
        }

        if ($this->status == 'process') {
            return asset('assets/svg/icons/Icon-Status-Proccess.svg');
        }

        return '';
    }

    /** Mengambil bank tujuan */
    public function getDestinationBankAttribute()
    {
        return $this->payment_account . ' a.n ' . $this->payment_on_behalf_of;
    }

    /** Mengkonversi tanggal pembayaran ke format Y-m-d sebelum masuk ke database */
    public function setPaymentDateAttribute($value)
    {
        $this->attributes['payment_date'] = formatFromTo($value, 'd/m/Y', 'Y-m-d H:i:s');
    }

    /**
     * Define total items price attribute.
     */
    public function getTotalItemsPriceAttribute(): int
    {
        return $this->ewalletTransactionItems()->exists()
            ? $this->ewalletTransactionItems()->sum('price')
            : $this->amount;
    }

    /**
     * Define ewallet unique id attribute.
     */
    public function getEwalletBelongsUniqueIdAttribute()
    {
        return $this->ewalletTransactionDetail()->exists()
            ? $this->ewalletTransactionDetail->ewallet->unique_id
            : 'Tidak ditemukan';
    }

    /**
     * Define ewallet unique id attribute.
     */
    public function getEwalletBelongsNameAttribute()
    {
        return $this->ewalletTransactionDetail()->exists()
            ? ($this->ewalletTransactionDetail->ewallet->ewalletable->studentGrades()->where('grade_status', 'active')->exists()
                ? $this->ewalletTransactionDetail->ewallet->ewalletable->studentGrades()->firstwhere('grade_status', 'active')->fullname
                : $this->ewalletTransactionDetail->ewallet->student_name)
            : 'Tidak ditemukan';
    }

    public function getEwalletTransactionTypeAttribute()
    {
        switch ($this->type) {
            case 'income':
                return 'Isi Saldo';
            case 'expense':
                return 'Tarik Saldo';
            case 'purchase':
                return $this->ewalletTransactionDetail()->exists() ? 'Penjualan - ' . $this->ewallet_belongs_name : 'Penjualan - Belum Ditentukan';
            default:
                return 'Tidak ditentukan';
        }
    }

    /**
     * Define ewallet transaction formatted created at attribute.
     */
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->translatedFormat('d F Y, H:i');
    }
}
