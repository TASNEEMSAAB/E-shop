<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::active()->get();
        
        $electronicsCategory = $categories->where('slug', 'electronics')->first();
        if ($electronicsCategory) {
            $products = [
                [
                    'name' => 'iPhone 14 Pro',
                    'description' => 'هاتف ذكي من أبل بمواصفات عالية',
                    'category_id' => $electronicsCategory->id,
                    'price' => 4499.99,
                    'stock_quantity' => 50,
                    'sku' => 'IPH14P-BLK-128',
                    'value_name' => 'أسود - 128GB',
                    'is_active' => true,
                    'admin_id' => 1,
                ],
                [
                    'name' => 'سامسونج جالاكسي S23',
                    'description' => 'هاتف ذكي من سامسونج بكاميرا متطورة',
                    'category_id' => $electronicsCategory->id,
                    'price' => 3899.99,
                    'stock_quantity' => 75,
                    'sku' => 'SGS23-GRN-256',
                    'value_name' => 'أخضر - 256GB',
                    'is_active' => true,
                    'admin_id' => 1,
                ],
                [
                    'name' => 'لابتوب ديل XPS 13',
                    'description' => 'لابتوب خفيف وقوي للعمل والترفيه',
                    'category_id' => $electronicsCategory->id,
                    'price' => 5999.99,
                    'stock_quantity' => 25,
                    'sku' => 'DLLXPS13-SLV',
                    'value_name' => 'فضي - 16GB RAM - 512GB SSD',
                    'is_active' => true,
                    'admin_id' => 1,
                ],
            ];

            foreach ($products as $product) {
                Product::create($product);
            }
        }

        $clothingCategory = $categories->where('slug', 'clothing')->first();
        if ($clothingCategory) {
            $products = [
                [
                    'name' => 'قميص رجالي قطني',
                    'description' => 'قميص قطني عالي الجودة',
                    'category_id' => $clothingCategory->id,
                    'price' => 129.99,
                    'stock_quantity' => 200,
                    'sku' => 'MSHRT-BLU-M',
                    'value_name' => 'أزرق - مقاس M',
                    'is_active' => true,
                    'admin_id' => 1,
                ],
                [
                    'name' => 'فستان نسائي صيفي',
                    'description' => 'فستان خفيف ومريح للصيف',
                    'category_id' => $clothingCategory->id,
                    'price' => 249.99,
                    'stock_quantity' => 150,
                    'sku' => 'WDRS-PNK-L',
                    'value_name' => 'وردي - مقاس L',
                    'is_active' => true,
                    'admin_id' => 1,
                ],
            ];

            foreach ($products as $product) {
                Product::create($product);
            }
        }

        
        Product::factory()->count(30)->create();
    }
}