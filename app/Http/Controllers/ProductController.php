<?php

namespace App\Http\Controllers;

use App\Models\HsnSacMaster;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('q', ''));

        $products = Product::where('user_id', Auth::id())
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('hsn_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Products/Index', [
            'products' => $products,
            'filters' => ['q' => $search],
        ]);
    }

    public function create()
    {
        return Inertia::render('Products/Create', [
            'hsnOptions' => $this->initialHsnOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        Product::create([
            'user_id' => Auth::id(),
            'name' => trim($validated['name']),
            'hsn_code' => $validated['hsn_code'] ? trim($validated['hsn_code']) : null,
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        return Inertia::render('Products/Edit', [
            'product' => $product,
            'hsnOptions' => $this->initialHsnOptions($product->hsn_code),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $this->validateProduct($request, $product->id);

        $product->update([
            'name' => trim($validated['name']),
            'hsn_code' => $validated['hsn_code'] ? trim($validated['hsn_code']) : null,
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->get('q', ''));

        $results = Product::where('user_id', Auth::id())
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('hsn_code', 'like', "%{$query}%");
                });
            })
            ->orderBy('name')
            ->limit(25)
            ->get(['id', 'name', 'hsn_code']);

        return response()->json($results);
    }

    /**
     * Validate product input and enforce per-user case-insensitive uniqueness.
     */
    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'hsn_code' => 'nullable|string|max:50',
        ]);

        $normalizedName = mb_strtolower(trim($validated['name']));
        $duplicateExists = Product::where('user_id', Auth::id())
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereRaw('LOWER(name) = ?', [$normalizedName])
            ->exists();

        if ($duplicateExists) {
            abort(redirect()->back()->withErrors([
                'name' => 'You already have a product with this name.',
            ])->withInput());
        }

        return $validated;
    }

    /**
     * Fetch initial HSN/SAC options for the selectbox, ensuring any saved code is included.
     */
    private function initialHsnOptions(?string $selectedCode = null)
    {
        $options = HsnSacMaster::orderBy('code')
            ->limit(50)
            ->get(['code', 'description']);

        if ($selectedCode && !$options->contains('code', $selectedCode)) {
            $selected = HsnSacMaster::where('code', $selectedCode)->first(['code', 'description']);
            if ($selected) {
                $options->prepend($selected);
            }
        }

        return $options;
    }
}
