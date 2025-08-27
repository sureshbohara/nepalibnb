<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Availability extends Model
{
    use HasFactory;

    protected $fillable = [
        'listing_id',
        'date',
        'status',
    ];

    public function listing(){
     return $this->belongsTo(Listing::class);
    }

}
