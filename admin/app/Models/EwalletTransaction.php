<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;

class EwalletTransaction extends Model
{
    use HasFactory, Notifiable;

    /** The attributes that aren't mass assignable. */
    protected $guarded = [];

    /**
     * Define appends.
     */
    protected $appends = [
        'total_items_price',
        'transaction_status',
    ];

    /** Relasi inverse one to many dengan Ewallet */
    public function ewallet()
    {
        return $this->belongsTo(Ewallet::class);
    }

    /**
     * Defnie has one relationship with ewallet transaction detail.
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

    /** Mengambil bank tujuan */
    public function getDestinationBankAttribute()
    {
        return $this->payment_account . ' a.n ' . $this->payment_on_behalf_of;
    }

    /** Mengambil nomimal transaksi + nomor berita transfer */
    public function getTotalAmountAttribute()
    {
        return $this->amount + $this->transfer_news_number;
    }

    public function scopeProcess()
    {
        return $this->where('status', 'process');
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

    public function getEwalletUniqueIdAttribute()
    {
        return $this->ewallet()->exists()
            ? $this->ewallet->unique_id
            : 'Belum ditentukan';
    }

    public function getTransactionStatusAttribute()
    {
        switch ($this->status) {
            case 'waiting':
                return 'Menunggu';
            case 'valid':
                return 'Berhasil';
            case 'invalid':
                return 'Gagal';
            case 'process':
                return 'Diproses';
            default:
                return '';
        }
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
}
