<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // إنشاء متاجر
         Store::factory(10)->create();

        // إنشاء أقسام
         Category::factory(10)->create();

        // إنشاء منتجات مربوطة بالمتاجر والأقسام
         Product::factory(100)->create();

       
        // $this->call([
        //     UserSeeder::class,
        //     CategorySeeder::class,
        // ]);
    }
}
