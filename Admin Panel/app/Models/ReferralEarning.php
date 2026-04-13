<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralEarning extends Model
{
    use HasFactory;

    protected $fillable = [
        'referrer_user_id',
        'referred_user_id',
        'order_id',
        'order_amount',
        'commission_percent',
        'earned_amount',
        'cap_amount',
        'status',
    ];

    protected $casts = [
        'order_amount'       => 'float',
        'commission_percent' => 'float',
        'earned_amount'      => 'float',
        'cap_amount'         => 'float',
    ];

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_user_id');
    }

    public function referred()
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
