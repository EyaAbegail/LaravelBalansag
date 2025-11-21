<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        \App\Models\Category::factory(5)->create()->each(function ($category) {
            $category->recipes()->saveMany(
                \App\Models\Recipe::factory(3)->make()
            )->each(function ($recipe) {
                $recipe->reviews()->saveMany(
                    \App\Models\Review::factory(2)->make()
                );
            });
        });
    }
}