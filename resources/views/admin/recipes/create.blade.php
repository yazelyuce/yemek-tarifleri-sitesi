@extends('admin.index')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-primary">
                    <h4 class="card-title text-white mb-0">Yeni Tarif Ekle</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tarif Görseli</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="row">
                            {{-- Yemek Adı --}}
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-bold">Yemek Adı</label>
                                <input type="text" name="title" class="form-control" placeholder="Örn: Kremalı Mantarlı Makarna" required>
                            </div>

                            {{-- Kategori Seçimi (YENİ) --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Kategori Seçiniz</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kısa Açıklama</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Tarif hakkında kısa bir bilgi..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Hazırlama (Dk)</label>
                                <input type="number" name="prep_time" class="form-control" placeholder="Örn: 15">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Pişirme (Dk)</label>
                                <input type="number" name="cook_time" class="form-control" placeholder="Örn: 20">
                            </div>
                            {{-- Porsiyon (YENİ) --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Porsiyon</label>
                                <input type="number" name="servings" class="form-control" placeholder="Örn: 4 Kişilik">
                            </div>
                        </div>

                        <h5 class="mb-3 text-success">Malzemeler</h5>
                        <div id="ingredients-container">
                            {{-- İlk malzeme satırı --}}
                            <div class="ingredient-item row mb-2">
                                <div class="col-md-5">
                                    <select name="ingredients[]" class="form-select">
                                        <option value="">Malzeme Seçiniz</option>
                                        @foreach($allIngredients as $ing)
                                            <option value="{{ $ing->id }}">{{ $ing->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="quantities[]" class="form-control" placeholder="Miktar">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="units[]" class="form-control" placeholder="Birim">
                                </div>
                            </div>
                        </div>

                        <button type="button" id="add-ingredient-btn" class="btn btn-sm btn-outline-success">
                            + Yeni Malzeme Ekle
                        </button>


                        <hr>
                        <h5 class="mb-3 text-primary">Hazırlanış Adımları</h5>
                        <div id="steps-container">
                            <div class="step-item mb-3 p-3 border rounded bg-light">
                                <label class="form-label fw-bold text-secondary">1. Adım</label>
                                <textarea name="steps[]" class="form-control" rows="2" placeholder="Örn: Soğanları küp küp doğrayın ve pembeleşinceye kadar kavurun." required></textarea>
                            </div>
                        </div>

                        <button type="button" id="add-step" class="btn btn-sm btn-soft-success mb-4">
                            <i class="iconoir-plus-circle me-1"></i> Yeni Adım Ekle
                        </button>

                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary px-5">Tarifi Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let stepCount = 1;
        document.getElementById('add-step').addEventListener('click', function() {
            stepCount++;
            const container = document.getElementById('steps-container');
            const newStep = `
            <div class="step-item mb-3 p-3 border rounded bg-light">
                <label class="form-label fw-bold text-secondary">${stepCount}. Adım</label>
                <textarea name="steps[]" class="form-control" rows="2" required></textarea>
            </div>
        `;
            container.insertAdjacentHTML('beforeend', newStep);
        });

        document.getElementById('add-ingredient-btn').addEventListener('click', function() {
            const container = document.getElementById('ingredients-container');

            // Yeni bir satır (row) oluşturuyoruz
            const newRow = `
        <div class="ingredient-item row mb-2 mt-2">
            <div class="col-md-5">
                <select name="ingredients[]" class="form-control">
                    <option value="">Malzeme Seçiniz</option>
                    @foreach($allIngredients as $ing)
            <option value="{{ $ing->id }}">{{ $ing->name }}</option>
                    @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" name="quantities[]" class="form-control" placeholder="Miktar">
        </div>
        <div class="col-md-4">
            <input type="text" name="units[]" class="form-control" placeholder="Birim">
        </div>
    </div>
`;

            container.insertAdjacentHTML('beforeend', newRow);
        });

    </script>




@endsection
