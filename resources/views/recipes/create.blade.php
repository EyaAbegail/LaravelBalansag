@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow border-0">
                <div class="card-header">
                    <h4 class="mb-0 text-white"><i class="fas fa-plus me-2"></i>Add New Recipe</h4>
                </div>
                <div class="card-body p-5">
                    <!-- Display Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Display Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h5>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('recipes.store') }}" method="POST" id="recipeForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8 mb-4">
                                <label for="title" class="form-label fw-bold">Recipe Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" 
                                       placeholder="Enter recipe title" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="category_id" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                            <label for="description" class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" 
                                      placeholder="Describe your recipe..." required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-4">
                                <label for="prep_time" class="form-label fw-bold">Prep Time (min) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('prep_time') is-invalid @enderror" 
                                       id="prep_time" name="prep_time" value="{{ old('prep_time') }}" 
                                       min="1" max="480" placeholder="15" required>
                                @error('prep_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="cook_time" class="form-label fw-bold">Cook Time (min) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('cook_time') is-invalid @enderror" 
                                       id="cook_time" name="cook_time" value="{{ old('cook_time') }}" 
                                       min="1" max="480" placeholder="30" required>
                                @error('cook_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="servings" class="form-label fw-bold">Servings <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('servings') is-invalid @enderror" 
                                       id="servings" name="servings" value="{{ old('servings') }}" 
                                       min="1" max="50" placeholder="4" required>
                                @error('servings')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-4">
                                <label for="difficulty" class="form-label fw-bold">Difficulty <span class="text-danger">*</span></label>
                                <select class="form-select @error('difficulty') is-invalid @enderror" 
                                        id="difficulty" name="difficulty" required>
                                    <option value="">Select Difficulty</option>
                                    <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                                    <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
                                </select>
                                @error('difficulty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="ingredients" class="form-label fw-bold">Ingredients <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('ingredients') is-invalid @enderror" 
                                      id="ingredients" name="ingredients" rows="6" 
                                      placeholder="2 cups flour&#10;1 cup sugar&#10;3 eggs" required>{{ old('ingredients') }}</textarea>
                            @error('ingredients')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Enter each ingredient on a new line</small>
                        </div>

                        <div class="mb-4">
                            <label for="instructions" class="form-label fw-bold">Instructions <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('instructions') is-invalid @enderror" 
                                      id="instructions" name="instructions" rows="6" 
                                      placeholder="Preheat oven to 350°F&#10;Mix dry ingredients&#10;Add wet ingredients" required>{{ old('instructions') }}</textarea>
                            @error('instructions')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Enter each instruction step on a new line</small>
                        </div>

                        <div class="mb-4">
                            <label for="image_url" class="form-label fw-bold">Image URL</label>
                            <input type="url" class="form-control @error('image_url') is-invalid @enderror" 
                                   id="image_url" name="image_url" value="{{ old('image_url') }}" 
                                   placeholder="https://example.com/recipe-image.jpg">
                            @error('image_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Optional: Add a URL to your recipe image</small>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('recipes.index') }}" class="btn btn-outline-secondary me-md-2" id="cancelBtn">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save me-2"></i>Save Recipe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('recipeForm');
        const inputs = form.querySelectorAll('input, textarea, select');
        const cancelBtn = document.getElementById('cancelBtn');
        let formSubmitted = false;

        // Function to save form data to sessionStorage
        function saveFormData() {
            const formData = {};
            inputs.forEach(input => {
                if (input.type !== 'submit' && input.type !== 'button') {
                    formData[input.name] = input.value;
                }
            });
            sessionStorage.setItem('recipeFormData', JSON.stringify(formData));
        }

        // Function to load form data from sessionStorage
        function loadFormData() {
            const savedData = sessionStorage.getItem('recipeFormData');
            if (savedData) {
                const formData = JSON.parse(savedData);
                inputs.forEach(input => {
                    if (formData[input.name] !== undefined && !input.value) {
                        input.value = formData[input.name];
                        
                        // Trigger change event for select elements to update UI
                        if (input.tagName === 'SELECT') {
                            input.dispatchEvent(new Event('change'));
                        }
                    }
                });
            }
        }

        // Function to clear saved form data
        function clearFormData() {
            sessionStorage.removeItem('recipeFormData');
        }

        // Save data on input change
        inputs.forEach(input => {
            input.addEventListener('input', saveFormData);
            input.addEventListener('change', saveFormData);
        });

        // Load saved data when page loads
        loadFormData();

        // Clear data on successful form submission
        form.addEventListener('submit', function(e) {
            formSubmitted = true;
            // Add a small delay to ensure the form is actually submitted
            setTimeout(() => {
                if (form.checkValidity()) {
                    clearFormData();
                }
            }, 100);
        });

        // Clear data when cancel button is clicked
        cancelBtn.addEventListener('click', function() {
            clearFormData();
        });

        // Clear data when leaving the page if form wasn't submitted
        window.addEventListener('beforeunload', function(e) {
            if (!formSubmitted) {
                // Don't clear data if the user is just refreshing
                if (e.currentTarget.performance.navigation.type !== 1) { // Not a refresh
                    clearFormData();
                }
            }
        });

        // Auto-save form data every 2 seconds as backup
        setInterval(saveFormData, 2000);

        // Remove validation styles when user starts typing
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) {
                    this.classList.remove('is-invalid');
                    const errorElement = this.nextElementSibling;
                    if (errorElement && errorElement.classList.contains('invalid-feedback')) {
                        errorElement.style.display = 'none';
                    }
                }
            });
        });

        // Add character counter for description
        const descriptionTextarea = document.getElementById('description');
        if (descriptionTextarea) {
            const charCount = document.createElement('small');
            charCount.className = 'text-muted float-end';
            charCount.textContent = '0/500 characters';
            descriptionTextarea.parentNode.appendChild(charCount);

            descriptionTextarea.addEventListener('input', function() {
                const count = this.value.length;
                charCount.textContent = `${count}/500 characters`;
                if (count > 500) {
                    charCount.classList.remove('text-muted');
                    charCount.classList.add('text-danger');
                } else {
                    charCount.classList.remove('text-danger');
                    charCount.classList.add('text-muted');
                }
            });

            // Initialize character count
            descriptionTextarea.dispatchEvent(new Event('input'));
        }

        // Calculate total time
        const prepTimeInput = document.getElementById('prep_time');
        const cookTimeInput = document.getElementById('cook_time');
        
        function updateTotalTime() {
            const prepTime = parseInt(prepTimeInput.value) || 0;
            const cookTime = parseInt(cookTimeInput.value) || 0;
            const totalTime = prepTime + cookTime;
            
            // Update or create total time display
            let totalTimeDisplay = document.getElementById('totalTimeDisplay');
            if (!totalTimeDisplay) {
                totalTimeDisplay = document.createElement('small');
                totalTimeDisplay.id = 'totalTimeDisplay';
                totalTimeDisplay.className = 'text-info';
                cookTimeInput.parentNode.appendChild(totalTimeDisplay);
            }
            
            if (totalTime > 0) {
                totalTimeDisplay.textContent = `Total time: ${totalTime} minutes`;
                totalTimeDisplay.style.display = 'block';
            } else {
                totalTimeDisplay.style.display = 'none';
            }
        }

        if (prepTimeInput && cookTimeInput) {
            prepTimeInput.addEventListener('input', updateTotalTime);
            cookTimeInput.addEventListener('input', updateTotalTime);
            updateTotalTime(); // Initialize
        }
    });
</script>

<style>
    .form-control:focus, .form-select:focus {
        border-color: #ff6b6b;
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 107, 0.25);
    }
    
    .is-invalid {
        border-color: #dc3545;
    }
    
    .invalid-feedback {
        display: block;
    }
    
    .card-header {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%) !important;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
        border: none;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #ff5252 0%, #ff7979 100%);
        transform: translateY(-1px);
    }
</style>
@endsection