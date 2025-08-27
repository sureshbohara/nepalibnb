<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
   
    public static function bootHasSlug()
    {
        static::creating(function ($model) {
            $model->generateSlug();
        });

        static::updating(function ($model) {
            $model->generateSlug();
        });
    }

  
    public function generateSlug(): void
    {
        $slugColumn = 'slug';
        $sourceColumn = property_exists($this, 'slugSource') ? $this->slugSource : 'title';

        if (empty($this->{$slugColumn}) && !empty($this->{$sourceColumn})) {
            $slug = Str::slug($this->{$sourceColumn});

            // Ensure uniqueness
            $originalSlug = $slug;
            $counter = 1;
            while (self::where($slugColumn, $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            $this->{$slugColumn} = $slug;
        }
    }
}
