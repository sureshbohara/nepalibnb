<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'image',
        'phone_number',
        'address',
        'city',
        'state',
        'country',
        'bio',
        'status',
        'email_verified_at',
    ];

    protected $dates = [
     'last_seen',
     ];
 
    protected $casts = [
        'email_verified_at' => 'datetime',
        'status' => 'boolean',
        'role' => 'string',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    

    public function isOnline(): bool{
        return $this->last_seen && $this->last_seen->diffInMinutes(now()) < 5;
    }






    public function getImageUrlAttribute(){
        return $this->image ? asset('storage/' . $this->image) : asset('default/noimage.png');
    }

    public function listings(){
        return $this->hasMany(Listing::class);
    }

    public function reviews(){
        return $this->hasMany(Review::class);
    }

    public function toggleStatus(): bool
    {
        $this->status = !$this->status;
        return $this->save();
    }

    public static function getTotalCustomer(){
        return self::where('role', 'guest')->count();
    }

    public static function getTotalHost(){
        return self::where('role', 'host')->count();
    }

    public static function getTotalCustomersLastWeek(){
        return self::where('role', 'guest')
                   ->where('created_at', '>=', now()->subWeek())
                   ->count();
    }

    public static function getTotalHostLastWeek(){
        return self::where('role', 'host')
                   ->where('created_at', '>=', now()->subWeek())
                   ->count();
    }




  public function favoriteListings(){
    return $this->belongsToMany(Listing::class, 'favorites')->withTimestamps();
  }


    public function bookings(){
        return $this->hasMany(\App\Models\Booking::class);
    }

    public function favorites(){
        return $this->hasMany(\App\Models\Favorite::class);
    }



    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }


}