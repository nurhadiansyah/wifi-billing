<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'invoice_number',
        'amount',
        'due_date',
        'status',

        'tripay_reference',
        'payment_method',
        'checkout_url',
        'instructions',
    ];

    // Relasi ke tabel User (Pelanggan)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Advance customer's next billing date to one month after this invoice's due_date,
     * only if their current tanggal_tagihan is still earlier (prevents double-advancing).
     */
    public function advanceUserBillingCycle(): ?string
    {
        $this->loadMissing('user');
        $user = $this->user;

        if (!$user || empty($this->due_date)) {
            return null;
        }

        $nextDueDate = Carbon::parse($this->due_date)->addMonthNoOverflow()->startOfDay();
        $currentDueDate = !empty($user->tanggal_tagihan)
            ? Carbon::parse($user->tanggal_tagihan)->startOfDay()
            : null;

        if ($currentDueDate === null || $currentDueDate->lt($nextDueDate)) {
            $formatted = $nextDueDate->format('Y-m-d');
            $user->update(['tanggal_tagihan' => $formatted]);
            return $formatted;
        }

        return $currentDueDate->format('Y-m-d');
    }
}
