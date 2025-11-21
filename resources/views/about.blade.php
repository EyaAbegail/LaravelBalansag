@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="display-4 text-center mb-5">About FlavorFolio</h1>
            
            <div class="card shadow">
                <div class="card-body p-5">
                    <h3 class="mb-4">Our Story</h3>
                    <p class="lead">
                        FlavorFolio was born from a passion for cooking and the desire to create a beautiful, 
                        organized space for all your favorite recipes.
                    </p>
                    
                    <p>
                        In today's digital age, we often find amazing recipes scattered across different websites, 
                        cookbooks, and handwritten notes. FlavorFolio brings everything together in one elegant, 
                        easy-to-use digital recipe book.
                    </p>

                    <h3 class="mt-5 mb-4">Features</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Organize recipes by categories</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Add personal notes and reviews</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Calculate cooking times</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Beautiful, responsive design</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Easy recipe sharing</li>
                    </ul>

                    <div class="mt-5 text-center">
                        <a href="{{ route('recipes.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus me-2"></i>Start Your Recipe Collection
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection