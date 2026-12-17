<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class ProductApiController extends Controller
{
    public function index() { return ProductResource::collection(Product::latest()->get()); }
    public function store(Request $request) {
        $data = $request->validate(['name'=>['required','string','max:255'],'category'=>['required','string','in:Pakaian,Aksesoris,Alat Tulis,Drinkware'],'price'=>['required','integer','min:0'],'stock'=>['required','integer','min:0'],'description'=>['nullable','string'],'is_featured'=>['sometimes','boolean']]);
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
        return (new ProductResource(Product::create($data)))->response()->setStatusCode(201);
    }
    public function show(Product $product) { return new ProductResource($product); }
    public function update(Request $request, Product $product) {
        $data = $request->validate(['name'=>['sometimes','required','string','max:255'],'category'=>['sometimes','required','string','in:Pakaian,Aksesoris,Alat Tulis,Drinkware'],'price'=>['sometimes','required','integer','min:0'],'stock'=>['sometimes','required','integer','min:0'],'description'=>['nullable','string'],'is_featured'=>['sometimes','boolean']]);
        if (isset($data['name']) && $data['name'] !== $product->name) $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
        $product->update($data); return new ProductResource($product->refresh());
    }
    public function destroy(Product $product) { $product->delete(); return response()->noContent(); }
}
