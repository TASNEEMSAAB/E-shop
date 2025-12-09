<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'الإلكترونيات',
                'description' => 'جميع الأجهزة الإلكترونية والكهربائية',
                'slug' => 'electronics',
                'is_active' => true,
                'admin_id' => 1,
            ],
            [
                'name' => 'ملابس',
                'description' => 'ملابس رجالية ونسائية وأطفال',
                'slug' => 'clothing',
                'is_active' => true,
                'admin_id' => 1,
            ],
            [
                'name' => 'منزل ومطبخ',
                'description' => 'أثاث وأدوات منزلية ومطبخ',
                'slug' => 'home-kitchen',
                'is_active' => true,
                'admin_id' => 1,
            ],
            [
                'name' => 'هواتف ذكية',
                'description' => 'هواتف ذكية ولوحية',
                'slug' => 'smartphones',
                'parent_id' => 1,
                'is_active' => true,
                'admin_id' => 1,
            ],
            [
                'name' => 'لابتوبات',
                'description' => 'أجهزة لابتوب ومحمولة',
                'slug' => 'laptops',
                'parent_id' => 1,
                'is_active' => true,
                'admin_id' => 1,
            ],
            [
                'name' => 'ملابس رجالية',
                'description' => 'ملابس للرجال',
                'slug' => 'mens-clothing',
                'parent_id' => 2,
                'is_active' => true,
                'admin_id' => 1,
            ],
            [
                'name' => 'ملابس نسائية',
                'description' => 'ملابس للنساء',
                'slug' => 'womens-clothing',
                'parent_id' => 2,
                'is_active' => true,
                'admin_id' => 1,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // إنشاء فئات عشوائية إضافية
        Category::factory()->count(20)->create();
    }
}