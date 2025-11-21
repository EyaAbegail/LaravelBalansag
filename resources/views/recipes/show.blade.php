@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Recipe Header -->
    <div class="row mb-5 fade-in">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('recipes.index') }}">Recipes</a></li>
                    <li class="breadcrumb-item active">{{ $recipe->title }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Recipe Image & Basic Info -->
            <div class="card shadow mb-4 border-0 fade-in">
                <img src="{{ $recipe->image_url }}" class="card-img-top" alt="{{ $recipe->title }}" style="height: 400px; object-fit: cover; border-radius: 20px 20px 0 0;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="category-badge" style="background-color: {{ $recipe->category->color }}">
                                {{ $recipe->category->name }}
                            </span>
                            <span class="badge difficulty-badge bg-{{ $recipe->difficulty == 'Easy' ? 'success' : ($recipe->difficulty == 'Medium' ? 'warning' : 'danger') }} ms-2">
                                {{ $recipe->difficulty }}
                            </span>
                        </div>
                        <div class="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star{{ $i <= floor($recipe->reviews->avg('rating')) ? '' : ($i <= $recipe->reviews->avg('rating') ? '-half-alt' : '') }}"></i>
                            @endfor
                            <small class="text-muted ms-2">({{ $recipe->reviews->count() }} reviews)</small>
                        </div>
                    </div>
                    
                    <h1 class="card-title display-4 fw-bold mb-3">{{ $recipe->title }}</h1>
                    <p class="lead text-muted mb-4">{{ $recipe->description }}</p>
                    
                    <!-- Recipe Stats -->
                    <div class="row text-center g-4 mb-4">
                        <div class="col-3">
                            <div class="border-end">
                                <div class="feature-icon" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <h5 class="fw-bold mt-2">{{ $recipe->prep_time }} min</h5>
                                <small class="text-muted">Prep Time</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="border-end">
                                <div class="feature-icon" style="width: 60px; height: 60px; font-size: 1.5rem; background: var(--gradient-primary);">
                                    <i class="fas fa-fire"></i>
                                </div>
                                <h5 class="fw-bold mt-2">{{ $recipe->cook_time }} min</h5>
                                <small class="text-muted">Cook Time</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="border-end">
                                <div class="feature-icon" style="width: 60px; height: 60px; font-size: 1.5rem; background: var(--gradient-secondary);">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h5 class="fw-bold mt-2">{{ $recipe->servings }}</h5>
                                <small class="text-muted">Servings</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="feature-icon" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);">
                                <i class="fas fa-star"></i>
                            </div>
                            <h5 class="fw-bold mt-2">{{ number_format($recipe->reviews->avg('rating'), 1) }}/5</h5>
                            <small class="text-muted">Rating</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ingredients -->
            <div class="card shadow border-0 mb-4 fade-in">
                <div class="card-header">
                    <h4 class="mb-0 text-white"><i class="fas fa-list me-2"></i>Ingredients</h4>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled ingredient-list">
                        @foreach(explode('\n', $recipe->ingredients) as $index => $ingredient)
                            @if(trim($ingredient))
                            <li class="d-flex align-items-center py-2">
                                <i class="fas fa-check-circle text-success me-3" style="font-size: 1.2rem;"></i>
                                <span class="fs-6">{{ $ingredient }}</span>
                            </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Instructions -->
            <div class="card shadow border-0 mb-4 fade-in">
                <div class="card-header">
                    <h4 class="mb-0 text-white"><i class="fas fa-list-ol me-2"></i>Instructions</h4>
                </div>
                <div class="card-body p-4">
                    @foreach(explode('\n', $recipe->instructions) as $index => $instruction)
                        @if(trim($instruction))
                        <div class="instruction-step">
                            <div class="d-flex align-items-start">
                                <span class="badge bg-primary rounded-circle me-3" style="width: 35px; height: 35px; line-height: 22px; font-size: 1rem;">
                                    {{ $index + 1 }}
                                </span>
                                <div class="flex-grow-1">
                                    <p class="mb-0 fs-6">{{ $instruction }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Actions -->
            <div class="card shadow border-0 mb-4 fade-in">
                <div class="card-header">
                    <h5 class="mb-0 text-white"><i class="fas fa-cog me-2"></i>Recipe Actions</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-3">
                        <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-edit me-2"></i>Edit Recipe
                        </a>
                        <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-lg" 
                                    onclick="return confirm('Are you sure you want to delete this recipe?')">
                                <i class="fas fa-trash me-2"></i>Delete Recipe
                            </button>
                        </form>
                        <a href="{{ route('recipes.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i>Back to Recipes
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reviews -->
            <div class="card shadow border-0 fade-in">
                <div class="card-header">
                    <h5 class="mb-0 text-white"><i class="fas fa-star me-2"></i>Recipe Reviews</h5>
                </div>
                <div class="card-body p-4">
                    @if($recipe->reviews->count() > 0)
                        @foreach($recipe->reviews->take(3) as $review)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong class="text-dark">{{ $review->reviewer_name }}</strong>
                                <div class="rating-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="mb-2 text-muted">{{ $review->comment }}</p>
                            <small class="text-muted">{{ $review->created_at->format('M j, Y') }}</small>
                        </div>
                        @endforeach
                        @if($recipe->reviews->count() > 3)
                        <div class="text-center">
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                View All {{ $recipe->reviews->count() }} Reviews
                            </a>
                        </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">No reviews yet. Be the first to review!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection