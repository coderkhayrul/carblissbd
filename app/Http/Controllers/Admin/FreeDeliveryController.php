<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class FreeDeliveryController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'enabled' => ['nullable', 'in:0,1'],
        ]);

        $products = Product::query()->without(['category', 'brand'])
            ->when(filled($filters['search'] ?? null), function ($query) use ($filters) {
                $term = '%' . $filters['search'] . '%';
                $query->where(fn ($match) => $match->where('name', 'like', $term)->orWhere('sku', 'like', $term));
            })
            ->when(isset($filters['enabled']), fn ($query) => $query->where('free_delivery', $filters['enabled']))
            ->orderBy('name')->orderBy('id')
            ->paginate(30, ['id', 'name', 'sku', 'status', 'publish', 'free_delivery'])
            ->withQueryString();

        return view('admin.promotions.free-delivery', compact('products', 'filters'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'products' => ['required', 'array', 'min:1', 'max:30'],
            'products.*' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'enabled' => ['required', 'boolean'],
        ]);

        Product::whereKey($data['products'])->update(['free_delivery' => (bool) $data['enabled']]);

        return back()->with('success', 'Free delivery updated for the selected products.');
    }
}
