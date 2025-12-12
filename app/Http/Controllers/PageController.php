<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use \Illuminate\Contracts\View\Factory, \Illuminate\Contracts\View\View;
use \Illuminate\Http\RedirectResponse, \Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Redirect;

class PageController extends Controller
{
    public function show(): View
    {
        return view('about');
    }

    public function index(Request $request): View
    {
        $query = Product::with('category');
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
            $query->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(4)->withQueryString();

        return view('catalog', ['products' => $products]);
    }

    public function create(): View
    {
        $categories = Category::all();
        return view('create-product', ['categories' => $categories]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|min:3|max:255',
            'description' => 'required|string|min:0',
            'price' => 'required|numeric|min:0',
            'discount' => 'numeric|min:0|max:100|nullable',
            'category_id' => 'exists:categories,id',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->discount = $request->discount ?? 0;
        $product->category_id = $request->category_id;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }
        $product->save();

        return redirect('/catalog');
    }

    public function destroy(int $id): RedirectResponse
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
        }
        return redirect('/catalog');
    }

    public function edit(int $id): View|Factory|Redirector|RedirectResponse
    {
        $product = Product::find($id);
        $categories = Category::all();
        if ($product) {
            return view('edite-product', ['product' => $product, 'categories' => $categories]);
        }

        return redirect('/catalog');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|min:3|max:255',
            'description' => 'required|string|min:0',
            'price' => 'required|numeric|min:0',
            'discount' => 'numeric|min:0|max:100|nullable',
            'category_id' => 'exists:categories,id',
            'image' => 'mimes:jpeg,jpg,png|nullable|image|max:2048'
        ]);

        $product = Product::find($id);

        if ($product) {
            $product->name = $request->name;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->discount = $request->discount;
            $product->category_id = $request->category_id;
            $product->save();
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }
        $product->save();

        return redirect('/catalog');
    }

}
