@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow border-0">
                <div class="card-header">
                    <h4 class="mb-0 text-white"><i class="fas fa-edit me-2"></i>Edit Recipe</h4>
                </div>
                <div class="card-body p-5">
                    <form action="{{ route('recipes.update', $recipe) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8 mb-4">
                                <label for="title" class="form-label fw-bold">Recipe Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title', $recipe->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="category_id" class="form-label fw-bold">Category</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id', $recipe->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" required>{{ old('description', $recipe->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-4">
                                <label for="prep_time" class="form-label fw-bold">Prep Time (min)</label>
                                <input type="number" class="form-control @error('prep_time') is-invalid @enderror" 
                                       id="prep_time" name="prep_time" value="{{ old('prep_time', $recipe->prep_time) }}" required>
                                @error('prep_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="cook_time" class="form-label fw-bold">Cook Time (min)</label>
                                <input type="number" class="form-control @error('cook_time') is-invalid @enderror" 
                                       id="cook_time" name="cook_time" value="{{ old('cook_time', $recipe->cook_time) }}" required>
                                @error('cook_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="servings" class="form-label fw-bold">Servings</label>
                                <input type="number" class="form-control @error('servings') is-invalid @enderror" 
                                       id="servings" name="servings" value="{{ old('servings', $recipe->servings) }}" required>
                                @error('servings')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="difficulty" class="form-label fw-bold">Difficulty</label>
                                <select class="form-select @error('difficulty') is-invalid @enderror" 
                                        id="difficulty" name="difficulty" required>
                                    <option value="">Select Difficulty</option>
                                    <option value="Easy" {{ old('difficulty', $recipe->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
                                    <option value="Medium" {{ old('difficulty', $recipe->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="Hard" {{ old('difficulty', $recipe->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
                                </select>
                                @error('difficulty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="ingredients" class="form-label fw-bold">Ingredients (one per line)</label>
                            <textarea class="form-control @error('ingredients') is-invalid @enderror" 
                                      id="ingredients" name="ingredients" rows="6" required>{{ old('ingredients', $recipe->ingredients) }}</textarea>
                            @error('ingredients')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Enter each ingredient on a new line</small>
                        </div>

                        <div class="mb-4">
                            <label for="instructions" class="form-label fw-bold">Instructions (one step per line)</label>
                            <textarea class="form-control @error('instructions') is-invalid @enderror" 
                                      id="instructions" name="instructions" rows="6" required>{{ old('instructions', $recipe->instructions) }}</textarea>
                            @error('instructions')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Enter each instruction step on a new line</small>
                        </div>

                        <div class="mb-4">
                            <label for="image_url" class="form-label fw-bold">Image URL</label>
                            <input type="url" class="form-control @error('image_url') is-invalid @enderror" 
                                   id="image_url" name="image_url" value="{{ old('image_url', $recipe->image_url) }}" 
                                   placeholder="https://example.com/image.jpg">
                            @error('image_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($recipe->image_url)
                            <div class="mt-2">
                                <small class="text-muted">Current Image:</small>
                                <img src="{{ $recipe->image_url }}" alt="Current recipe image" class="img-thumbnail mt-1" style="max-height: 100px;">
                            </div>
                            @endif
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-outline-secondary me-md-2">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Recipe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Add some client-side validation or enhancements
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const inputs = form.querySelectorAll('input, textarea, select');
        
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) {
                    this.classList.remove('is-invalid');
                }
            });
        });
    });
</script>
@endsection