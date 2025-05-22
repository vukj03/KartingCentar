<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
USE App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth; 
class ProductController extends Controller
{
    public function list(){
        return view("product-list",[
            "products" => Product::all()
        ]);
    }
    public function add(){
        return view('product-create', [
            "categories" => Category::all()
        ]);
    }
    public function create(Request $request){
        dd("Uspesno ste poslali podatke");

    }
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('product-show', compact('product'));
    }
  
public function edit($id)
{
    $product = Product::findOrFail($id);
    $categories = Category::all();

    // Osiguraj da samo admin može da pristupi
    if (Auth::user()->role_id !== 1) {
        abort(403);
    }

    return view('edit', compact('product', 'categories'));
}
public function update(Request $request, $id)
{
    if (Auth::user()->role_id !== 1) {
        abort(403);
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $product = Product::findOrFail($id);

    // Ako je poslata nova slika
    if ($request->hasFile('image')) {
        // Snimi novu sliku u storage/app/public/images
        $path = $request->file('image')->store('images', 'public');
        // Snimi putanju u bazu
        $product->image = $path;
    }

    // Ažuriraj ostale podatke
    $product->name = $request->input('name');
    $product->description = $request->input('description');
    $product->price = $request->input('price');
    $product->category_id = $request->input('category_id');

    $product->save();

    return redirect()->route('product-list')->with('success', 'Proizvod uspešno izmenjen.');
}



public function destroy($id)
{
    if (Auth::user()->role_id !== 1) {
        abort(403);
    }

    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->route('product-list')->with('success', 'Proizvod je uspešno obrisan.');
}

}
