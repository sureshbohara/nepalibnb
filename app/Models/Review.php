<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';
    
      protected $fillable = [
        'listing_id',
        'user_id',
        'name',
        'email',
        'address',
        'rating',
        'image',
        'review',
        'content',
        'display_on',
        'order_level',
        'status',
        'user_id',
        'listing_id',
    ];


     protected $casts = [
        'status' => 'boolean',
        'rating' => 'integer',
        'order_level' => 'integer',
    ];

     public function user(){
        return $this->belongsTo(User::class);
    }

    public function listing(){
        return $this->belongsTo(Listing::class);
    }


    

    // Get image URL attribute
    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('storage/' . $this->image) : asset(config('app.default_image', 'default/noimage.png'));
    }

    // Toggle review status
    public function toggleStatus(){
        $this->status = !$this->status;
        $this->save();
    }

    // Scope for active reviews
    public function scopeActive($query){
        return $query->where('status', 1);
    }

    // Scope to order by order_level
    public function scopeOrdered($query){
        return $query->orderBy('order_level', 'asc');
    }

    // Get paginated records
    public static function getRecords(){
        return self::ordered()->paginate(15);
    }

    // Get average review rating
    public static function getAvgRating(){
        return self::where('status', 1)->avg('rating');
    }

  public static function getTotalReview(){
    return self::count();
  }
  
   
  public static function getTotalReviewLastWeek(){
     return self::where('created_at', '>=', now()->subWeek())->count();
  }
  

}
