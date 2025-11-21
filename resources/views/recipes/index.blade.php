@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-5 fade-in">
        <div class="col-lg-8">
            <h1 class="display-4 fw-bold">
                @if(request('category') && $categories->firstWhere('id', request('category')))
                    {{ $categories->firstWhere('id', request('category'))->name }} Recipes
                @elseif(request('difficulty'))
                    {{ request('difficulty') }} Recipes
                @elseif(request('search'))
                    Search Results for "{{ request('search') }}"
                @else
                    All Recipes
                @endif
            </h1>
            <p class="lead text-muted">
                @if(request()->hasAny(['search', 'category', 'difficulty']))
                    Showing {{ $recipes->total() }} recipe(s)
                    @if(request('search'))
                        matching "{{ request('search') }}"
                    @endif
                    @if(request('category'))
                        in {{ $categories->firstWhere('id', request('category'))->name }}
                    @endif
                    @if(request('difficulty'))
                        with {{ strtolower(request('difficulty')) }} difficulty
                    @endif
                @else
                    Discover amazing recipes from our collection
                @endif
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('recipes.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Add New Recipe
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="card shadow border-0 mb-4 fade-in">
        <div class="card-body">
            <form action="{{ route('recipes.index') }}" method="GET" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" 
                               class="form-control" 
                               name="search" 
                               placeholder="Search recipes..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="category" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="difficulty" onchange="this.form.submit()">
                            <option value="">All Difficulties</option>
                            <option value="Easy" {{ request('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                            <option value="Medium" {{ request('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="Hard" {{ request('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        @if(request()->hasAny(['search', 'category', 'difficulty']))
                        <a href="{{ route('recipes.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Active Filters -->
    @if(request()->hasAny(['search', 'category', 'difficulty']))
    <div class="mb-4 fade-in">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <small class="text-muted me-2">Active filters:</small>
            
            @if(request('search'))
            <span class="badge bg-primary">
                Search: "{{ request('search') }}"
                <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="text-white ms-1">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
            
            @if(request('category'))
            @php
                $activeCategory = $categories->firstWhere('id', request('category'));
            @endphp
            @if($activeCategory)
            <span class="badge" style="background-color: {{ $activeCategory->color }}">
                Category: {{ $activeCategory->name }}
                <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="text-white ms-1">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
            @endif
            
            @if(request('difficulty'))
            <span class="badge bg-{{ request('difficulty') == 'Easy' ? 'success' : (request('difficulty') == 'Medium' ? 'warning' : 'danger') }}">
                Difficulty: {{ request('difficulty') }}
                <a href="{{ request()->fullUrlWithQuery(['difficulty' => null]) }}" class="text-white ms-1">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
            
            <a href="{{ route('recipes.index') }}" class="btn btn-sm btn-outline-secondary ms-2">
                Clear All
            </a>
        </div>
    </div>
    @endif

    <!-- Recipes Grid -->
    <div class="row">
        @foreach($recipes as $recipe)
        <div class="col-xl-4 col-lg-6 mb-4 fade-in">
            <div class="card recipe-card h-100">
                <div class="position-relative">
                    <img src="{{ $recipe->image_url ?? 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=300&q=80' }}" 
                         class="card-img-top" 
                         alt="{{ $recipe->title }}"
                         style="height: 220px; object-fit: cover;">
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
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">{{ $recipe->title }}</h5>
                    <p class="card-text text-muted flex-grow-1">{{ Str::limit($recipe->description, 120) }}</p>
                    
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
                    
                    <div class="mt-auto">
                        <div class="d-grid gap-2 d-md-flex">
                            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-primary flex-fill">
                                <i class="fas fa-eye me-2"></i>View
                            </a>
                            <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" 
                                        onclick="return confirm('Are you sure you want to delete this recipe?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($recipes->isEmpty())
    <div class="text-center py-5 fade-in">
        <div class="mb-4">
            <i class="fas fa-utensils fa-4x text-muted"></i>
        </div>
        <h3 class="text-muted">No recipes found</h3>
        <p class="text-muted mb-4">
            @if(request()->hasAny(['search', 'category', 'difficulty']))
                Try adjusting your filters or search terms
            @else
                Start by adding your first recipe to your collection!
            @endif
        </p>
        <a href="{{ route('recipes.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus me-2"></i>Add Your First Recipe
        </a>
    </div>
    @endif

    <!-- Pagination -->
    @if($recipes->hasPages())
    <div class="d-flex justify-content-center mt-5 fade-in">
        <nav>
            {{ $recipes->withQueryString()->links() }}
        </nav>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.querySelector('input[name="search"]');
    
    // Auto-submit search after typing stops (with delay)
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            filterForm.submit();
        }, 500);
    });
    
    // Prevent form submission on enter in search field
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            filterForm.submit();
        }
    });
});
</script>
@endsection