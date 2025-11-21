<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition()
    {
        $reviews = [
            ['name' => 'Sarah Johnson', 'comment' => 'This recipe was absolutely delicious! My whole family loved it.'],
            ['name' => 'Mike Chen', 'comment' => 'Easy to follow instructions and turned out perfect. Will make again!'],
            ['name' => 'Emily Rodriguez', 'comment' => 'The flavors were amazing. Definitely adding this to my regular rotation.'],
            ['name' => 'David Thompson', 'comment' => 'Great recipe! Made it for guests and received many compliments.'],
            ['name' => 'Lisa Wang', 'comment' => 'Simple ingredients but incredible taste. Highly recommend!'],
            ['name' => 'James Wilson', 'comment' => 'Followed the recipe exactly and it turned out wonderful.'],
            ['name' => 'Maria Garcia', 'comment' => 'Perfect balance of flavors. My new favorite recipe!'],
            ['name' => 'Robert Brown', 'comment' => 'Easy to make and tasted restaurant-quality. Impressive!']
        ];

        $review = $this->faker->randomElement($reviews);

        return [
            'recipe_id' => \App\Models\Recipe::factory(),
            'reviewer_name' => $review['name'],
            'rating' => $this->faker->numberBetween(4, 5),
            'comment' => $review['comment'],
        ];
    }
}