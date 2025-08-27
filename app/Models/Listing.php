<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasSlug;

class Listing extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'address',
        'city',
        'province',
        'image',
        'gallery',
        'house_rules',
        'accommodate',
        'latitude',
        'longitude',
        'new_price',
        'cleaning_fee',
        'service_fee',
        'listing_type',
        'cancellation_policy',
        'instant_bookable',
        'status',
        'views',
        'meta_keywords',
        'meta_description'
    ];

    protected $casts = [
        'new_price' => 'decimal:2',
        'cleaning_fee' => 'decimal:2',
        'service_fee' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'instant_bookable' => 'boolean',
        'views' => 'integer',
        'gallery' => 'array',
        'house_rules' => 'array',
        'accommodate' => 'array',
    ];



    public static function getTotalListing(){
        return self::count();
    }

    public static function getTotalListingsLastWeek(){
        return self::where('created_at', '>=', now()->subWeek())
                   ->count();
    }

    public function toggleStatus(){
        $this->status = !$this->status;
        $this->save();
    }

    // Image Accessor
    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('storage/' . $this->image) : asset(config('app.default_image', 'default/noimage.png'));
    }



    // Gallery Accessor
    public function getGalleryUrlAttribute(): array
    {
        if (!$this->gallery) return [];
        return array_map(fn($img) => asset('storage/' . $img), $this->gallery);
    }

    // Scopes
    public function scopeActive($query){
        return $query->where('status', true);
    }

    public function scopeAvailable($query){
        return $query->where('status', false);
    }

    // Relationships
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function amenities(){
    return $this->belongsToMany(Amenity::class, 'amenity_listing');
   }

    public function availabilities(){
        return $this->hasMany(Availability::class);
    }

    public function pricingRules(){
        return $this->hasMany(PricingRule::class);
    }

    public function reviews(){
     return $this->hasMany(Review::class);
    }


    public static function getRecords(){
    $query = self::query();

    if (!is_null(request('status')) && request('status') !== '') {
        $query->where('status', request('status'));
    }

    if (request()->filled('city')) {
        $query->where('city', request('city'));
    }

    if (request()->filled('listing_type')) {
        $query->where('listing_type', request('listing_type'));
    }

    if (request()->filled('user_id') && is_numeric(request('user_id'))) {
        $query->where('user_id', request('user_id'));
    }

    return $query->orderByDesc('id')->paginate(15);
   }



  public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites', 'listing_id', 'user_id')
                    ->withTimestamps();
    }


 

}
