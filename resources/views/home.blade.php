@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content fade-in">
                    <h1 class="display-3 fw-bold mb-4">Discover & Create Amazing Recipes</h1>
                    <p class="lead mb-5">FlavorFolio is your digital kitchen companion. Organize your recipes, discover new flavors, and share your culinary creations with the world.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('recipes.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-utensils me-2"></i>Explore Recipes
                        </a>
                        <a href="{{ route('recipes.create') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-plus me-2"></i>Add Your Recipe
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="floating-animation">
                        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Cooking Illustration" class="img-fluid rounded-3 shadow-lg" style="max-height: 500px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4 fade-in">
                    <div class="stats-counter">{{ \App\Models\Recipe::count() }}+</div>
                    <p class="text-muted">Recipes</p>
                </div>
                <div class="col-md-3 mb-4 fade-in">
                    <div class="stats-counter">{{ \App\Models\Category::count() }}+</div>
                    <p class="text-muted">Categories</p>
                </div>
                <div class="col-md-3 mb-4 fade-in">
                    <div class="stats-counter">{{ \App\Models\Review::count() }}+</div>
                    <p class="text-muted">Reviews</p>
                </div>
                <div class="col-md-3 mb-4 fade-in">
                    <div class="stats-counter">100+</div>
                    <p class="text-muted">Food Lovers</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Recipes -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center">Featured Recipes</h2>
            <div class="row">
                @foreach($featuredRecipes as $recipe)
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="card recipe-card">
                        <div class="position-relative">
                            <img src="{{ $recipe->image_url }}" class="card-img-top" alt="{{ $recipe->title }}">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge difficulty-badge bg-{{ $recipe->difficulty == 'Easy' ? 'success' : ($recipe->difficulty == 'Medium' ? 'warning' : 'danger') }}">
                                    {{ $recipe->difficulty }}
                                </span>
                            </div>
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="category-badge" style="background-color: {{ $recipe->category->color }}">
                                    {{ $recipe->category->name }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $recipe->title }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($recipe->description, 120) }}</p>
                            
                            <div class="recipe-meta d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-clock text-primary me-2"></i>
                                    <small>{{ $recipe->total_time }} mins</small>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-utensils text-success me-2"></i>
                                    <small>{{ $recipe->servings }} servings</small>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-star text-warning me-2"></i>
                                    <small>{{ number_format($recipe->reviews->avg('rating'), 1) }}</small>
                                </div>
                            </div>
                            
                            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-primary w-100">
                                View Recipe <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('recipes.index') }}" class="btn btn-outline-primary btn-lg">
                    View All Recipes <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-gradient-primary text-white">
        <div class="container">
            <h2 class="section-title text-center text-white">Why Choose FlavorFolio?</h2>
            <div class="row">
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="text-center p-4">
                        <div class="feature-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Organize Recipes</h4>
                        <p class="mb-0">Keep all your favorite recipes in one beautiful, organized digital cookbook.</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="text-center p-4">
                        <div class="feature-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Discover New Tastes</h4>
                        <p class="mb-0">Explore thousands of recipes from various cuisines and cooking styles.</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="text-center p-4">
                        <div class="feature-icon">
                            <i class="fas fa-share-alt"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Share & Connect</h4>
                        <p class="mb-0">Share your culinary creations and connect with other food enthusiasts.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center">Popular Categories</h2>
            <div class="row">
                @foreach($categories as $category)
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="card text-center border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="category-icon mb-3" style="color: {{ $category->color }}; font-size: 3rem;">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <h5 class="card-title fw-bold">{{ $category->name }}</h5>
                            <p class="card-text text-muted">{{ $category->recipes_count }} recipes</p>
                            <a href="{{ route('recipes.index') }}?category={{ $category->id }}" 
                               class="btn btn-outline-primary btn-sm">
                                Explore
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center">What Our Users Say</h2>
            <div class="row">
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="testimonial-card">
                        <div class="rating-stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="mb-3">"FlavorFolio has completely transformed how I organize my recipes. It's beautiful and so easy to use!"</p>
                        <div class="d-flex align-items-center">
                            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" 
                                 alt="User" class="rounded-circle me-3" width="50" height="50">
                            <div>
                                <h6 class="mb-0 fw-bold">Sarah Johnson</h6>
                                <small class="text-muted">Home Chef</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="testimonial-card">
                        <div class="rating-stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="mb-3">"As a professional chef, I appreciate the clean design and powerful features. Highly recommended!"</p>
                        <div class="d-flex align-items-center">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" 
                                 alt="User" class="rounded-circle me-3" width="50" height="50">
                            <div>
                                <h6 class="mb-0 fw-bold">Michael Chen</h6>
                                <small class="text-muted">Professional Chef</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="testimonial-card">
                        <div class="rating-stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="mb-3">"Finally, a recipe app that's both beautiful and functional. My recipe collection has never been more organized!"</p>
                        <div class="d-flex align-items-center">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" 
                                 alt="User" class="rounded-circle me-3" width="50" height="50">
                            <div>
                                <h6 class="mb-0 fw-bold">Emily Rodriguez</h6>
                                <small class="text-muted">Food Blogger</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 gradient-bg text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-3">Ready to Start Your Culinary Journey?</h2>
                    <p class="mb-0">Join thousands of food lovers who are already organizing and sharing their recipes with FlavorFolio.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('recipes.create') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-plus me-2"></i>Add Your First Recipe
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection