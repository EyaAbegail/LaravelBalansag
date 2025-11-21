<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition()
    {
        $categories = [
            ['name' => 'Breakfast', 'description' => 'Start your day right', 'color' => '#FF6B6B'],
            ['name' => 'Lunch', 'description' => 'Quick and delicious meals', 'color' => '#4ECDC4'],
            ['name' => 'Dinner', 'description' => 'Hearty evening meals', 'color' => '#45B7D1'],
            ['name' => 'Desserts', 'description' => 'Sweet treats and baked goods', 'color' => '#96CEB4'],
            ['name' => 'Vegetarian', 'description' => 'Plant-based delights', 'color' => '#FFEAA7'],
            ['name' => 'Quick & Easy', 'description' => '30 minutes or less', 'color' => '#DDA0DD'],
        ];

        $category = $this->faker->randomElement($categories);

        return [
            'name' => $category['name'],
            'description' => $category['description'],
            'color' => $category['color'],
        ];
    }
}