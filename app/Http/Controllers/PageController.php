<?php

namespace App\Http\Controllers;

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

    public function index(): View
    {
        $products = Product::all();
        return view('catalog', ['products' => $products]);
    }

    public function create(): View
    {
        return view('create-product');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|min:3|max:255',
            'description' => 'required|string|min:0',
            'price' => 'required|numeric|min:0',
            'discount' => 'numeric|min:0|max:100|nullable',
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->discount = $request->discount ?? 0;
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
        if ($product) {
            return view('edite-product', ['product' => $product]);
        }

        return redirect('/catalog');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $product = Product::find($id);

        if ($product) {
            $product->name = $request->name;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->discount = $request->discount;
            $product->save();
        }

        return redirect('/catalog');
    }

}
