<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RecipeFactory extends Factory
{
    public function definition()
    {
        $difficulties = ['Easy', 'Medium', 'Hard'];
        $recipeTemplates = $this->getRecipeTemplates();
        $recipe = $this->faker->randomElement($recipeTemplates);

        return [
            'title' => $recipe['title'],
            'description' => $recipe['description'],
            'ingredients' => implode('\n', $recipe['ingredients']),
            'instructions' => implode('\n', $recipe['instructions']),
            'prep_time' => $recipe['prep_time'],
            'cook_time' => $recipe['cook_time'],
            'servings' => $recipe['servings'],
            'difficulty' => $recipe['difficulty'],
            'image_url' => $recipe['image_url'],
            'category_id' => \App\Models\Category::factory(),
        ];
    }

    private function getRecipeTemplates()
    {
        return [
            [
                'title' => 'Classic Chocolate Chip Cookies',
                'description' => 'Soft and chewy chocolate chip cookies that are perfect for any occasion.',
                'ingredients' => [
                    '2 1/4 cups all-purpose flour',
                    '1 tsp baking soda',
                    '1 tsp salt',
                    '1 cup butter, softened',
                    '3/4 cup granulated sugar',
                    '3/4 cup packed brown sugar',
                    '2 large eggs',
                    '2 tsp vanilla extract',
                    '2 cups chocolate chips'
                ],
                'instructions' => [
                    'Preheat oven to 375°F (190°C).',
                    'Combine flour, baking soda, and salt in small bowl.',
                    'Beat butter, sugars, and vanilla in large mixer bowl.',
                    'Add eggs one at a time, beating well after each addition.',
                    'Gradually beat in flour mixture.',
                    'Stir in chocolate chips.',
                    'Drop by rounded tablespoon onto ungreased baking sheets.',
                    'Bake for 9 to 11 minutes or until golden brown.'
                ],
                'prep_time' => 20,
                'cook_time' => 10,
                'servings' => 24,
                'difficulty' => 'Easy',
                'image_url' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80'
            ],
            [
                'title' => 'Creamy Mushroom Pasta',
                'description' => 'Rich and creamy pasta with sautéed mushrooms and Parmesan cheese.',
                'ingredients' => [
                    '8 oz fettuccine pasta',
                    '2 tbsp olive oil',
                    '3 cloves garlic, minced',
                    '1 lb mushrooms, sliced',
                    '1 cup heavy cream',
                    '1/2 cup grated Parmesan',
                    '2 tbsp fresh parsley, chopped',
                    'Salt and pepper to taste'
                ],
                'instructions' => [
                    'Cook pasta according to package directions.',
                    'Heat olive oil in large skillet over medium heat.',
                    'Add garlic and mushrooms, cook until golden.',
                    'Stir in heavy cream and bring to simmer.',
                    'Add Parmesan cheese and stir until melted.',
                    'Drain pasta and add to sauce.',
                    'Toss to coat and garnish with parsley.'
                ],
                'prep_time' => 10,
                'cook_time' => 20,
                'servings' => 4,
                'difficulty' => 'Medium',
                'image_url' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80'
            ],
            [
                'title' => 'Vegetable Stir Fry',
                'description' => 'Quick and healthy vegetable stir fry with colorful veggies and soy sauce.',
                'ingredients' => [
                    '2 tbsp vegetable oil',
                    '1 bell pepper, sliced',
                    '1 carrot, julienned',
                    '1 cup broccoli florets',
                    '1 cup snap peas',
                    '2 cloves garlic, minced',
                    '1 tbsp ginger, grated',
                    '3 tbsp soy sauce',
                    '1 tbsp honey',
                    '1 tsp sesame oil'
                ],
                'instructions' => [
                    'Heat oil in wok or large skillet over high heat.',
                    'Add garlic and ginger, stir for 30 seconds.',
                    'Add carrots and broccoli, stir fry for 3 minutes.',
                    'Add bell pepper and snap peas, cook 2 more minutes.',
                    'Mix soy sauce, honey, and sesame oil.',
                    'Pour sauce over vegetables and toss to coat.',
                    'Serve immediately over rice.'
                ],
                'prep_time' => 15,
                'cook_time' => 10,
                'servings' => 3,
                'difficulty' => 'Easy',
                'image_url' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80'
            ],
            [
                'title' => 'Beef Tacos',
                'description' => 'Classic ground beef tacos with fresh toppings and crispy shells.',
                'ingredients' => [
                    '1 lb ground beef',
                    '1 onion, diced',
                    '2 cloves garlic, minced',
                    '1 packet taco seasoning',
                    '8 taco shells',
                    '1 cup lettuce, shredded',
                    '1 tomato, diced',
                    '1 cup cheddar cheese, shredded',
                    '1/2 cup sour cream'
                ],
                'instructions' => [
                    'Brown ground beef in skillet over medium heat.',
                    'Add onion and garlic, cook until softened.',
                    'Stir in taco seasoning and water according to package.',
                    'Simmer for 10 minutes.',
                    'Warm taco shells according to package directions.',
                    'Fill shells with beef mixture.',
                    'Top with lettuce, tomato, cheese, and sour cream.'
                ],
                'prep_time' => 15,
                'cook_time' => 20,
                'servings' => 4,
                'difficulty' => 'Easy',
                'image_url' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80'
            ],
            [
                'title' => 'Chicken Alfredo',
                'description' => 'Creamy Alfredo sauce with grilled chicken over fettuccine pasta.',
                'ingredients' => [
                    '8 oz fettuccine',
                    '2 chicken breasts',
                    '2 tbsp olive oil',
                    '4 cloves garlic, minced',
                    '1 cup heavy cream',
                    '1 cup Parmesan, grated',
                    '4 tbsp butter',
                    'Salt and pepper to taste',
                    'Fresh parsley for garnish'
                ],
                'instructions' => [
                    'Cook pasta according to package directions.',
                    'Season chicken with salt and pepper.',
                    'Heat oil in skillet and cook chicken until golden.',
                    'Remove chicken and slice into strips.',
                    'In same skillet, melt butter and sauté garlic.',
                    'Add cream and bring to simmer.',
                    'Stir in Parmesan until sauce thickens.',
                    'Add pasta and chicken to sauce, toss to coat.'
                ],
                'prep_time' => 15,
                'cook_time' => 25,
                'servings' => 4,
                'difficulty' => 'Medium',
                'image_url' => 'https://images.unsplash.com/photo-1598866594230-a7c12756260f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80'
            ],
            [
                'title' => 'Berry Smoothie Bowl',
                'description' => 'Colorful and nutritious smoothie bowl topped with fresh fruits and granola.',
                'ingredients' => [
                    '2 cups frozen mixed berries',
                    '1 banana',
                    '1/2 cup Greek yogurt',
                    '1/4 cup milk or almond milk',
                    '1 tbsp honey',
                    'Toppings: granola, fresh berries, coconut flakes'
                ],
                'instructions' => [
                    'Combine frozen berries, banana, yogurt, milk, and honey in blender.',
                    'Blend until smooth and creamy.',
                    'Pour into bowl and arrange toppings.',
                    'Serve immediately.'
                ],
                'prep_time' => 10,
                'cook_time' => 0,
                'servings' => 2,
                'difficulty' => 'Easy',
                'image_url' => 'https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80'
            ],
            [
                'title' => 'Classic Beef Burger',
                'description' => 'Juicy beef burgers with all the classic toppings on toasted buns.',
                'ingredients' => [
                    '1 lb ground beef (80/20)',
                    '4 burger buns',
                    '4 slices cheese',
                    '1 onion, sliced',
                    '1 tomato, sliced',
                    'Lettuce leaves',
                    'Ketchup and mustard',
                    'Salt and pepper to taste'
                ],
                'instructions' => [
                    'Form beef into 4 patties, season with salt and pepper.',
                    'Heat grill or skillet to medium-high heat.',
                    'Cook burgers 4-5 minutes per side for medium.',
                    'Add cheese during last minute of cooking.',
                    'Toast buns lightly.',
                    'Assemble burgers with desired toppings.'
                ],
                'prep_time' => 15,
                'cook_time' => 10,
                'servings' => 4,
                'difficulty' => 'Easy',
                'image_url' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80'
            ],
            [
                'title' => 'Vegetable Lasagna',
                'description' => 'Layered pasta with ricotta cheese, vegetables, and marinara sauce.',
                'ingredients' => [
                    '9 lasagna noodles',
                    '2 cups ricotta cheese',
                    '2 cups mozzarella, shredded',
                    '1/2 cup Parmesan, grated',
                    '3 cups marinara sauce',
                    '2 cups mixed vegetables (zucchini, spinach, mushrooms)',
                    '1 egg',
                    '2 tbsp fresh basil, chopped'
                ],
                'instructions' => [
                    'Cook noodles according to package directions.',
                    'Sauté vegetables until tender.',
                    'Mix ricotta, egg, and half the Parmesan.',
                    'Spread thin layer of sauce in baking dish.',
                    'Layer noodles, ricotta mixture, vegetables, and sauce.',
                    'Repeat layers, ending with sauce and mozzarella.',
                    'Bake at 375°F for 45 minutes until bubbly.'
                ],
                'prep_time' => 30,
                'cook_time' => 45,
                'servings' => 6,
                'difficulty' => 'Medium',
                'image_url' => 'https://images.unsplash.com/photo-1574894709920-11b28e7367e3?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80'
            ],
            [
                'title' => 'Banana Bread',
                'description' => 'Moist and flavorful banana bread perfect for breakfast or snacks.',
                'ingredients' => [
                    '3 ripe bananas, mashed',
                    '1/3 cup melted butter',
                    '3/4 cup sugar',
                    '1 egg, beaten',
                    '1 tsp vanilla extract',
                    '1 tsp baking soda',
                    'Pinch of salt',
                    '1 1/2 cups all-purpose flour'
                ],
                'instructions' => [
                    'Preheat oven to 350°F (175°C).',
                    'Mix bananas and melted butter in large bowl.',
                    'Stir in sugar, egg, and vanilla.',
                    'Sprinkle baking soda and salt over mixture.',
                    'Add flour and mix until combined.',
                    'Pour into greased loaf pan.',
                    'Bake for 55-60 minutes until toothpick comes out clean.'
                ],
                'prep_time' => 15,
                'cook_time' => 60,
                'servings' => 8,
                'difficulty' => 'Easy',
                'image_url' => 'https://images.unsplash.com/photo-1586444248902-2f64eddc13df?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80'
            ],
            [
                'title' => 'Shrimp Scampi',
                'description' => 'Garlic butter shrimp served over linguine pasta with lemon and parsley.',
                'ingredients' => [
                    '8 oz linguine',
                    '1 lb shrimp, peeled and deveined',
                    '4 cloves garlic, minced',
                    '1/2 cup white wine',
                    '4 tbsp butter',
                    '2 tbsp olive oil',
                    '1/4 cup parsley, chopped',
                    '1 lemon, juiced',
                    'Salt and red pepper flakes'
                ],
                'instructions' => [
                    'Cook pasta according to package directions.',
                    'Heat oil and butter in large skillet.',
                    'Add garlic and cook until fragrant.',
                    'Add shrimp and cook until pink.',
                    'Pour in wine and lemon juice, simmer 2 minutes.',
                    'Stir in parsley and seasonings.',
                    'Add cooked pasta and toss to coat.'
                ],
                'prep_time' => 15,
                'cook_time' => 15,
                'servings' => 4,
                'difficulty' => 'Medium',
                'image_url' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80'
            ]
        ];
    }
}