<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_trx_id',
        'name',
        'phone',
        'city',
        'address',
        'proof',
        'payment_method',
        'currency',
        'exchange_rate',
        'grand_total_amount',
        'is_paid',
        'status',
        'notes',
    ];

    public static function generateUniqueTrxId()
    {
        $prefix = 'DP';
        do {
            $randomString = $prefix.mt_rand(1000, 9999); // Contoh hasil: DP1234
        } while (self::where('booking_trx_id', $randomString)->exists());

        return $randomString;
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
