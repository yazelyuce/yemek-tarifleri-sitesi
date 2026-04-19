@extends('admin.index')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">



                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Kayıtlı Yemek Tarifleri</h4>
                    <a href="{{ route('recipes.create') }}" class="btn btn-primary btn-sm">
                        <i class="iconoir-plus-circle me-1"></i> Yeni Tarif Ekle
                    </a>
                </div>

                <div class="card-body border-bottom">
                    <form action="{{ route('recipes.index') }}" method="GET" class="row g-3">
                        <div class="col-md-6">
                            <input type="text" name="search" class="form-control" placeholder="Yemek adı veya açıklama ara..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-4">
                            <select name="category" class="form-select">
                                <option value="">Tüm Kategoriler</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-dark w-100">
                                <i class="iconoir-search"></i> Filtrele
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0 align-middle"> {{-- align-middle ekledim ki yazılar resmin ortasına hizalansın --}}
                            <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th style="width: 80px;">Görsel</th> {{-- 1. BAŞLIK BURAYA --}}
                                <th>Yemek Adı</th>
                                <th>Hazırlama/Pişirme</th>
                                <th>Eklenme Tarihi</th>
                                <th class="text-end">İşlemler</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($recipes as $recipe)
                                <tr>
                                    <td>{{ $recipe->id }}</td>

                                    {{-- 2. GÖRSEL HÜCRESİ BURAYA --}}
                                    <td>
                                        @if($recipe->image_path)
                                            <img src="{{ asset('storage/' . $recipe->image_path) }}"
                                                 alt="{{ $recipe->title }}"
                                                 class="rounded border shadow-sm"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center border"
                                                 style="width: 60px; height: 60px;">
                                                <i class="iconoir-image text-muted" style="font-size: 20px;"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="fw-bold text-dark">{{ $recipe->title }}</span>
                                        <p class="text-muted small mb-0">{{ Str::limit($recipe->description, 50) }}</p>
                                    </td>
                                    <td>{{ $recipe->prep_time }} dk / {{ $recipe->cook_time }} dk</td>
                                    <td>{{ $recipe->created_at->format('d.m.Y') }}</td>

                                    <td class="text-end">
                                        <a href="{{ route('recipes.show', $recipe->id) }}" class="btn btn-sm btn-soft-info me-1">
                                            <i class="iconoir-eye"></i>
                                        </a>

                                        <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-sm btn-soft-warning me-1">
                                            <i class="iconoir-edit-pencil"></i>
                                        </a>

                                        <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger" onclick="return confirm('Bu tarifi silmek istediğinize emin misiniz?')">
                                                <i class="iconoir-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Henüz hiç tarif eklenmemiş.</td> {{-- colspan'i 6 yaptım --}}
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
