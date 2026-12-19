<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'reservation_id',
        'payment_method',
        'amount',
        'payment_status',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function transactions()
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'unpaid' => 'Unpaid',
            'partially_paid' => 'Partially Paid',
            'paid' => 'Paid',
            default => 'Unknown',
        };
    }

    public function getRemainingAmountAttribute(): float
    {
        if ($this->reservation->status === 'cancelled') {
            return 0;
        }

        return max(
            0,
            (float) $this->reservation->total_price
                - (float) $this->amount
        );
    }
}
