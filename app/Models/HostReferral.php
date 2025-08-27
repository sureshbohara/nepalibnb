<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostReferral extends Model
{
    use HasFactory;

    protected $table = 'host_referrals';

    protected $fillable = [
        'referrer_id',
        'referred_email',
        'referral_code',
        'status',
    ];

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }


    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

   
    public function markAsRewarded()
    {
        $this->status = 'rewarded';
        $this->save();
    }
}
