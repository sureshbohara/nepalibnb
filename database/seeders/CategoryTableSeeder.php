<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;

class CategoryTableSeeder extends Seeder
{
    public function run(): void
    {
        $parentCategories = [
            [
                'name' => 'Homes',
                'excerpt' => 'Book places to stay—houses, apartments, unique homes, and more.',
                'image' => null,
                'font_icon' => 'fa-solid fa-house',
                'order_level' => 1,
                'display_on' => 'menu',
                'meta_keywords' => 'homes, accommodations, rentals, stay',
                'meta_description' => 'Find the perfect place to stay—homes, apartments, cabins, and unique spaces.',
                'category_type' => 'listing',
            ],
            [
                'name' => 'Experiences',
                'excerpt' => 'Unique activities led by hosts—things to do around the world.',
                'image' => null,
                'font_icon' => 'fa-solid fa-person-hiking', 
                'order_level' => 2,
                'display_on' => 'menu',
                'meta_keywords' => 'experiences, activities, tours, local experiences',
                'meta_description' => 'Discover unforgettable experiences hosted by locals—tours, workshops, and more.',
                'category_type' => 'listing',
            ],
            [
                'name' => 'Services',
                'excerpt' => 'Additional services to make your trip smoother and more enjoyable.',
                'image' => null,
                'font_icon' => 'fa-solid fa-concierge-bell', 
                'order_level' => 3,
                'display_on' => 'menu',
                'meta_keywords' => 'services, concierge, extras',
                'meta_description' => 'Enhance your stay with helpful services—cleaning, concierge, and more.',
                'category_type' => 'other',
            ],
        ];

        foreach ($parentCategories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                array_merge(
                    [
                        'slug' => Str::slug($category['name']),
                        'status' => 1,
                    ],
                    $category
                )
            );
        }
        $homes = Category::where('name', 'Homes')->first();
        if ($homes) {
            $childCategories = [
                'House', 'Apartment', 'Cabin', 'Villa', 'Guesthous', 'Cottage'
            ];

            foreach ($childCategories as $index => $childName) {
                Category::updateOrCreate(
                    ['name' => $childName],
                    [
                        'slug' => Str::slug($childName),
                        'parent_id' => $homes->id,
                        'excerpt' => null,
                        'image' => null,
                        'font_icon' => null,
                        'order_level' => $index + 1,
                        'display_on' => 'search_filter',
                        'meta_keywords' => null,
                        'meta_description' => null,
                        'category_type' => 'listing',
                        'status' => 1,
                    ]
                );
            }
        }
    }
}
