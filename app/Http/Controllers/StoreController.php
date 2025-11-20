<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::where('user_id', Auth::id())->get();
        return view('store-index', compact('stores'));
    }

    public function create()
    {
        $store = Store::where('user_id', Auth::id())->first();
        if ($store) {
            return redirect()->route('stores.edit', ['id' => $store->id]);
        }

        return view('store-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|max:100',
            'description' => 'nullable',
            'address'     => 'nullable',
            'contact'     => 'nullable|max:50',
            'image'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $imageName = null;
        if($request->hasFile('image')){
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('stores'), $imageName);
        }

        $store = Store::create([
            'name'        => $request->name,
            'description' => $request->description,
            'address'     => $request->address,
            'contact'     => $request->contact,
            'user_id'     => Auth::id(),
            'image'       => $imageName,
        ]);

        return redirect()->route('stores.show', ['id' => $store->id]);
    }

    public function show($id)
    {
        $store = Store::with('products')->findOrFail($id);
        $products = $store->products;
        return view('store-show', compact('store', 'products'));
    }

    public function edit($id)
    {
        $store = Store::findOrFail($id);
        if ($store->user_id != Auth::id()) abort(403);

        return view('store-edit', compact('store'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|max:100',
            'description' => 'nullable',
            'address'     => 'nullable',
            'contact'     => 'nullable|max:50',
            'image'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $store = Store::findOrFail($id);
        if ($store->user_id != Auth::id()) abort(403);

        $data = [
            'name'        => $request->name,
            'description' => $request->description,
            'address'     => $request->address,
            'contact'     => $request->contact,
        ];

        if($request->hasFile('image')){
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('stores'), $imageName);
            $data['image'] = $imageName;
        }

        $store->update($data);

        return redirect()->route('stores.show', ['id' => $store->id]);
    }


    public function destroy($id)
    {
        $store = Store::findOrFail($id);
        if ($store->user_id != Auth::id()) abort(403);

        $store->delete();
        return redirect()->route('stores.index');
    }

    public function addProduct($id)
    {
        $store = Store::findOrFail($id);
        if ($store->user_id != Auth::id()) abort(403);

        $categories = Category::all();
        return view('store-add-product', compact('store', 'categories'));
    }

    public function storeProduct(Request $request, $id)
    {
        $store = Store::findOrFail($id);
        if ($store->user_id != Auth::id()) abort(403);

        $request->validate([
            'name'          => 'required|max:50',
            'price'         => 'required|numeric',
            'descriptions'  => 'required',
            'image'         => 'required|image|mimes:jpg,png,jpeg|max:2048',
            'categories_id' => 'required|exists:categories,id',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('products'), $imageName);

        Product::create([
            'name'          => $request->name,
            'price'         => $request->price,
            'descriptions'  => $request->descriptions,
            'image'         => $imageName,
            'categories_id' => $request->categories_id,
            'store_id'      => $store->id,
        ]);

        return redirect()->route('stores.show', ['id' => $store->id]);
    }
}
