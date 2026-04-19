@extends('admin.index') {{-- Admin panelinin ana yapısını miras alıyoruz --}}

@section('content')
    <div class="container py-4">

        @if($featuredRecipe)
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card bg-dark text-white border-0 overflow-hidden shadow-lg" style="height: 400px;">
                        <img src="{{ asset('storage/' . $featuredRecipe->image_path) }}" class="card-img opacity-50" style="object-fit: cover; height: 100%;">
                        <div class="card-img-overlay d-flex flex-column justify-content-center text-center">
                            <h5 class="badge bg-warning text-dark mx-auto px-3 py-2 mb-3">EDİTÖRÜN SEÇİMİ</h5>
                            <h1 class="display-4 fw-bold">{{ $featuredRecipe->title }}</h1>
                            <p class="card-text fs-5">{{ Str::limit($featuredRecipe->description, 150) }}</p>
                            <a href="{{ route('recipes.show', $featuredRecipe->id) }}" class="btn btn-primary btn-lg mx-auto mt-3 shadow">Tarifi İncele</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0 text-dark">Yeni Tarifler</h3>
            <a href="{{ route('recipes.index') }}" class="text-primary text-decoration-none">Tümünü Gör →</a>
        </div>

        <div class="row">
            @foreach($newRecipes as $recipe)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm recipe-card">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $recipe->image_path) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-light text-dark shadow-sm">
                        <i class="iconoir-timer text-warning me-1"></i>{{ $recipe->cook_time }} dk
                    </span>
                        </div>
                        <div class="card-body">
                            <small class="text-primary fw-bold text-uppercase" style="font-size: 0.7rem;">{{ $recipe->category->name }}</small>
                            <h5 class="card-title fw-bold mt-1 text-dark">{{ $recipe->title }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($recipe->description, 80) }}</p>
                        </div>
                        <div class="card-footer bg-white border-0 pb-3">
                            <a href="{{ route('recipes.show', $recipe->id) }}" class="btn btn-outline-primary btn-sm w-100">Tarife Git</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <style>
        .recipe-card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }
    </style>
@endsection
