<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
   protected $fillable = [
        'user_id',
        'listing_id',
        'check_in',
        'check_out',
        'special_requests',
        'terms_accepted',
        'adults',
        'children',
        'infants',
        'pets',
        'phone_number',
        'total_price',
        'pay_status',
        'status',
        'transaction_id',
        'payment_screenshot',
    ];



      protected $casts = [
        'check_in'        => 'date',
        'check_out'       => 'date',
        'terms_accepted'  => 'boolean',
        'total_price'     => 'decimal:2',
        'adults'          => 'integer',
        'children'        => 'integer',
        'infants'         => 'integer',
        'pets'            => 'integer',
    ];


    public function getImageUrlAttribute(): string
    {
        return $this->payment_screenshot ? asset('storage/' . $this->payment_screenshot) : asset(config('app.default_image', 'default/noimage.png'));
    }



    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }
}
