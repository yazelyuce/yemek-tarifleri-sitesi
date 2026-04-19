@extends('admin.index')

@section('content')
    <div class="row">
        <div class="col-lg-9">
            <div class="card shadow border-0">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-5 mb-4 mb-md-0">
                            <div class="recipe-image-container text-center">
                                @if($recipe->image_path)
                                    <img src="{{ asset('storage/' . $recipe->image_path) }}"
                                         alt="{{ $recipe->title }}"
                                         class="img-fluid rounded shadow-sm border"
                                         style="width: 100%; max-height: 350px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded border" style="height: 300px;">
                                        <i class="iconoir-image text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-7">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h2 class="fw-bold mb-0 text-dark">{{ $recipe->title }}</h2>
                                <span class="badge bg-soft-primary text-primary px-3">{{ $recipe->category->name ?? 'Kategorisiz' }}</span>
                            </div>

                            <hr class="my-3 opacity-50">

                            <div class="row text-center bg-light rounded py-3 mx-0">
                                <div class="col-4 border-end">
                                    <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem;">Hazırlama</small>
                                    <span class="fw-bold text-dark"><i class="iconoir-timer me-1 text-warning"></i>{{ $recipe->prep_time ?? '-' }} dk</span>
                                </div>
                                <div class="col-4 border-end">
                                    <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem;">Pişirme</small>
                                    <span class="fw-bold text-dark"><i class="iconoir-fire-flame me-1 text-danger"></i>{{ $recipe->cook_time ?? '-' }} dk</span>
                                </div>
                                <div class="col-4">
                                    <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem;">Porsiyon</small>
                                    <span class="fw-bold text-dark"><i class="iconoir-group me-1 text-info"></i>{{ $recipe->servings }} Kişilik</span>
                                </div>
                            </div>

                            @if($recipe->description)
                                <div class="mt-4">
                                    <h6 class="text-muted fw-bold">Kısa Açıklama</h6>
                                    <p class="mb-0">{{ $recipe->description }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <hr class="my-5">

                    <div class="row">
                        <div class="col-md-5 border-end">
                            <h5 class="mb-4 text-success d-flex align-items-center">
                                <i class="iconoir-apple-half me-2"></i> Malzemeler
                            </h5>
                            <ul class="list-group list-group-flush">
                                @foreach($recipe->ingredients as $ingredient)
                                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0">
                                        <span><i class="iconoir-check-circle-solid me-2 text-success" style="font-size: 0.8rem;"></i>{{ $ingredient->name }}</span>
                                        <span class="badge bg-soft-success text-success rounded-pill">
                                            {{ $ingredient->pivot->quantity }} {{ $ingredient->pivot->unit }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="col-md-7 ps-md-4">
                            <h5 class="mb-4 text-primary d-flex align-items-center">
                                <i class="iconoir-list-italic me-2"></i> Hazırlanış Adımları
                            </h5>
                            <div class="steps-list">
                                @forelse($recipe->steps as $step)
                                    <div class="d-flex mb-4">
                                        <div class="me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 30px; height: 30px; font-size: 0.9rem;">
                                                {{ $step->step_number }}
                                            </div>
                                        </div>
                                        <div class="w-100 pt-1">
                                            <p class="mb-0 text-dark">{{ $step->instruction }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4 bg-light rounded">
                                        <p class="text-muted mb-0">Bu tarif için henüz adım eklenmemiş.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card shadow border-0 mb-3">
                <div class="card-header bg-white fw-bold">Yönetim</div>
                <div class="card-body">
                    <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-warning w-100 mb-3 shadow-sm text-white">
                        <i class="iconoir-edit-pencil me-1"></i> Tarifi Düzenle
                    </a>
                    <a href="{{ route('recipes.index') }}" class="btn btn-outline-secondary w-100 shadow-sm">
                        <i class="iconoir-arrow-left me-1"></i> Listeye Dön
                    </a>
                </div>
            </div>

            <div class="card bg-soft-info border-0 shadow-sm">
                <div class="card-body small text-info">
                    <i class="iconoir-info-empty me-1"></i> Bu tarif en son <b>{{ $recipe->updated_at->diffForHumans() }}</b> güncellendi.
                </div>
            </div>
        </div>
    </div>
@endsection
