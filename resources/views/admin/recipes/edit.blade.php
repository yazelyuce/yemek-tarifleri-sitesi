@extends('admin.index')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            {{-- 1. Form etiketine enctype eklemeyi unutma --}}
            <form action="{{ route('recipes.update', $recipe->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Tarif Görseli</label>

                    {{-- 2. Mevcut resmi kullanıcıya göster --}}
                    @if($recipe->image_path)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $recipe->image_path) }}" alt="Mevcut Resim" class="rounded border" style="width: 150px;">
                            <p class="small text-muted">Mevcut görsel. Değiştirmek istemiyorsanız boş bırakın.</p>
                        </div>
                    @endif

                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                {{-- ... Diğer inputlar (Title, Category vs.) --}}

                <div class="card shadow">
                    <div class="card-header bg-warning text-white">
                        <h4 class="mb-0">Tarifi Düzenle: {{ $recipe->title }}</h4>
                    </div>
                    <div class="card-body">
                        {{-- Ana Bilgiler (Title, Category, Servings vb.) --}}
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Yemek Adı</label>
                                <input type="text" name="title" class="form-control" value="{{ $recipe->title }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="category_id" class="form-select" required>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $recipe->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Porsiyon ve Zamanlar --}}
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Porsiyon</label>
                                <input type="number" name="servings" class="form-control" value="{{ $recipe->servings }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Hazırlama (Dk)</label>
                                <input type="number" name="prep_time" class="form-control" value="{{ $recipe->prep_time }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Pişirme (Dk)</label>
                                <input type="number" name="cook_time" class="form-control" value="{{ $recipe->cook_time }}">
                            </div>
                        </div>


                        <h5 class="text-success mb-3">Malzemeler</h5>
                        <div id="ingredients-container">
                            @foreach($recipe->ingredients as $index => $ingredient)
                                <div class="ingredient-item row mb-2 p-2 border-bottom align-items-center">
                                    <div class="col-md-4">
                                        <select name="ingredients[]" class="form-select">
                                            @foreach($allIngredients as $ing)
                                                <option value="{{ $ing->id }}" {{ $ingredient->id == $ing->id ? 'selected' : '' }}>
                                                    {{ $ing->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="quantities[]" class="form-control" value="{{ $ingredient->pivot->quantity }}" placeholder="Miktar">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="units[]" class="form-control" value="{{ $ingredient->pivot->unit }}" placeholder="Birim">
                                    </div>
                                    {{-- SİLME BUTONU --}}
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-ingredient">
                                            <i class="fa fa-trash"></i> Sil
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" id="add-ingredient-btn" class="btn btn-sm btn-outline-success mt-2">
                            + Yeni Malzeme Ekle
                        </button>


                        <hr>
                        <h5 class="text-primary mb-3">Hazırlanış Adımları</h5>
                        <div id="steps-container">
                            @foreach($recipe->steps as $index => $step)
                                <div class="step-item mb-3 p-3 border rounded bg-light">
                                    <label class="form-label fw-bold">Adım {{ $index + 1 }}</label>
                                    <textarea name="steps[]" class="form-control" rows="2" required>{{ $step->instruction }}</textarea>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" id="add-step" class="btn btn-sm btn-outline-success mt-2">
                            + Yeni Adım Ekle
                        </button>
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">Değişiklikleri Kaydet</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- JavaScript kısmı create sayfasıyla neredeyse aynı, sadece başlangıç sayısını ayarlıyoruz --}}
    <script>
        let stepCount = {{ $recipe->steps->count() }};
        document.getElementById('add-step').addEventListener('click', function() {
            stepCount++;
            const container = document.getElementById('steps-container');
            const newStep = `
            <div class="step-item mb-3 p-3 border rounded bg-light">
                <label class="form-label fw-bold">Adım ${stepCount}</label>
                <textarea name="steps[]" class="form-control" rows="2" required></textarea>
            </div>
        `;
            container.insertAdjacentHTML('beforeend', newStep);
        });
    </script>

    <script>
        document.getElementById('add-ingredient-btn').addEventListener('click', function() {
            const container = document.getElementById('ingredients-container');

            // Buradaki HTML koduna da silme butonunu ekliyoruz
            const newRow = `
        <div class="ingredient-item row mb-2 mt-2 p-2 border-bottom align-items-center">
            <div class="col-md-4">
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
        <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger btn-sm remove-ingredient">
                <i class="fa fa-trash"></i> Sil
            </button>
        </div>
    </div>
`;

            container.insertAdjacentHTML('beforeend', newRow);
        });


        // Var olan veya yeni eklenen silme butonlarına tıklandığında
        document.addEventListener('click', function(e) {
            if (e.target && (e.target.classList.contains('remove-ingredient') || e.target.closest('.remove-ingredient'))) {
                const row = e.target.closest('.ingredient-item');

                // Eğer sayfada en az bir malzeme kalsın istiyorsan bu kontrolü ekleyebilirsin
                if (document.querySelectorAll('.ingredient-item').length > 1) {
                    row.remove();
                } else {
                    alert('En az bir malzeme kalmalıdır!');
                }
            }
        });

    </script>

@endsection
