<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Traits\HasSlug;
class Category extends Model
{
    use HasFactory,HasSlug;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'excerpt',
        'image',
        'font_icon',
        'order_level',
        'display_on',
        'meta_keywords',
        'meta_description',
        'status',
        'category_type',
    ];

    protected $casts = [
        'status' => 'boolean',
        'order_level' => 'integer',
    ];


    public static function getTotalCategory(){
        return self::count();
    }

    public static function getTotalCategoryLastWeek(){
        return self::where('created_at', '>=', now()->subWeek())
                   ->count();
    }

 
    public function getImageUrlAttribute(){
        return $this->image ? asset('storage/' . $this->image) : asset(config('app.default_image', 'default/noimage.png'));
    }

    public function toggleStatus(){
        $this->status = !$this->status;
        $this->save();
    }


    public function scopeActive($query){
        return $query->where('status', 1);
    }


    public function scopeOrdered($query){
        return $query->orderBy('order_level', 'asc');
    }

    public function scopeByType($query, $type){
        return $query->where('category_type', $type);
    }

    public function scopeDisplayedOn($query, $location){
        return $query->where('display_on', $location);
    }

 
    public static function getRecords(){
        $query = self::query();

        if (!is_null(request('status')) && request('status') !== '') {
            $query->where('status', request('status'));
        }
        if (!empty($filters['display_on'])) {
            $query->where('display_on', $filters['display_on']);
        }
         if (!empty(request('category_type'))) {
            $query->where('category_type', request('category_type'));
        }


          if (request()->filled('name')) {
            $query->where('name', 'LIKE', '%' . request('name') . '%');
        }

       return $query->ordered()->paginate(15);
    }

 
    public function parent(){
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(){
        return $this->hasMany(Category::class, 'parent_id');
    }

     public function listings(){
        return $this->hasMany(Listing::class);
    }
    

   public static function getCategories($depth = 3){
        return self::with(['children' => function ($query) use ($depth) {
            if ($depth > 0) {
                $query->with(['children' => fn($q) => $q->with('children')->active()->ordered()])
                     ->active()
                     ->ordered();
            }
        }])
        ->where('parent_id', null)
        ->select('id', 'parent_id', 'name', 'image', 'slug','font_icon')
        ->active()
        ->ordered()
        ->get();
    }




}