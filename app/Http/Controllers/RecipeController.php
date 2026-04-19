<?php

namespace App\Http\Controllers;

use App\Models\Recipe;      // Recipe modelini tanıtıyoruz
use App\Models\Category;    // Hatanın sebebi olan Category modelini tanıtıyoruz
use App\Models\RecipeStep;  // Adımlar için bu modeli de tanıtalım
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Ingredient;

class RecipeController extends Controller
{

    public function index(Request $request)
    {
        // Arama ve filtreleme için query oluşturuyoruz
        $query = Recipe::query()->with('category');

        // Yemek Adı veya Açıklama ile Arama
        $query->when($request->search, function ($q) use ($request) {
            $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        });

        // Kategoriye Göre Filtreleme
        $query->when($request->category, function ($q) use ($request) {
            $q->where('category_id', $request->category);
        });

        // Sonuçları getir (En son eklenen en üstte olsun)
        $recipes = $query->latest()->get();

        // Filtreleme için tüm kategorileri de gönderiyoruz
        $categories = Category::all();

        return view('admin.recipes.index', compact('recipes', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $allIngredients = Ingredient::all(); // Malzemeleri çekiyoruz

        // compact içine 'allIngredients' değişkenini ekliyoruz
        return view('admin.recipes.create', compact('categories', 'allIngredients'));
    }
    public function store(Request $request)
    {
        // 1. Verileri doğrula
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'servings' => 'required|integer',
        ]);

        // Tüm form verilerini al
        $data = $request->all();

        // 2. Resim yükleme kontrolü (Burada veriyi bir kez alıp üzerine ekliyoruz)
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('recipes', 'public');
            $data['image_path'] = $path;
        }

        // 3. Slug ve User ID hazırlığı
        $data['slug'] = Str::slug($request->title) . '-' . time();
        $data['user_id'] = 1;

        // 4. Tarifi Kaydet (Artık image_path verisi $data içinde korunuyor)
        $recipe = \App\Models\Recipe::create($data);

        // 5. Dinamik Adımları Kaydet
        if ($request->has('steps')) {
            foreach ($request->steps as $index => $instruction) {
                \App\Models\RecipeStep::create([
                    'recipe_id' => $recipe->id,
                    'step_number' => $index + 1,
                    'instruction' => $instruction
                ]);
            }
        }

        // 6. Malzemeleri Kaydet (Pivot Tablo)
        if ($request->has('ingredients')) {
            $ingredients = [];
            foreach ($request->ingredients as $key => $id) {
                if ($id) {
                    $ingredients[$id] = [
                        'quantity' => $request->quantities[$key],
                        'unit' => $request->units[$key]
                    ];
                }
            }
            $recipe->ingredients()->sync($ingredients);
        }

        return redirect()->route('recipes.index')->with('success', 'Tarif başarıyla kaydedildi!');
    }

    public function show($id)
    {
        // ID'ye göre tarifi bul
        $recipe = Recipe::with(['steps', 'category'])->findOrFail($id);
        return view('admin.recipes.show', compact('recipe'));
        // Detay sayfasına gönder

    }


    public function edit(string $id)
    {
        $recipe = Recipe::with(['steps', 'ingredients'])->findOrFail($id);
        $categories = Category::all();
        $allIngredients = Ingredient::all(); // Malzemeleri çekiyoruz

        // compact içine 'allIngredients' değişkenini ekliyoruz
        return view('admin.recipes.edit', compact('recipe', 'categories', 'allIngredients'));
    }


    public function update(Request $request, string $id)
    {
        $recipe = Recipe::findOrFail($id);

        // 1. Form verilerini al
        $data = $request->all();

        // 2. Yeni Resim Yükleme Kontrolü
        if ($request->hasFile('image')) {
            // Varsa eski resmi fiziksel olarak silmek istersen (isteğe bağlı):
            // if($recipe->image_path) { \Storage::disk('public')->delete($recipe->image_path); }

            $path = $request->file('image')->store('recipes', 'public');
            $data['image_path'] = $path;
        }

        // 3. Slug Güncelleme (Zaman damgası ekleyerek çakışmayı önleyelim)
        $data['slug'] = Str::slug($request->title) . '-' . time();

        // 4. Ana bilgileri güncelle (Burada image_path varsa o da güncellenir)
        $recipe->update($data);

        // 5. Adımları Güncelle (Eskileri silip yenileri ekliyoruz)
        $recipe->steps()->delete();
        if ($request->has('steps')) {
            foreach ($request->steps as $index => $instruction) {
                if ($instruction) {
                    $recipe->steps()->create([
                        'step_number' => $index + 1,
                        'instruction' => $instruction
                    ]);
                }
            }
        }

        // 6. Malzemeleri Güncelle (Sync ile)
        if ($request->has('ingredients')) {
            $ingredientsData = [];
            foreach ($request->ingredients as $key => $ingredientId) {
                if (!empty($ingredientId)) {
                    $ingredientsData[$ingredientId] = [
                        'quantity' => $request->quantities[$key] ?? null,
                        'unit' => $request->units[$key] ?? null,
                    ];
                }
            }
            $recipe->ingredients()->sync($ingredientsData);
        }

        return redirect()->route('recipes.index')->with('success', 'Tarif başarıyla güncellendi!');
    }


    public function destroy($id)
    {
        // 1. Veritabanında bu ID'ye sahip tarifi bul
        $recipe = \App\Models\Recipe::findOrFail($id);

        // 2. Tarifi sil
        $recipe->delete();

        // 3. Seni boş sayfada bırakmasın, listeye geri göndersin
        return redirect()->route('recipes.index')->with('success', 'Tarif başarıyla silindi!');
    }
}
