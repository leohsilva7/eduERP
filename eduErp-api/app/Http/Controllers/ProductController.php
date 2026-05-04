<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Partner;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'per_page' => ['integer', 'min:1', 'max:50'],
            'page_number' => ['integer', 'min:1'],
        ]);
        $products = Product::query()
            ->with(['partner:id,name'])
            ->paginate(perPage: $validated['per_page'] ?? 10, page: $validated['page_number'] ?? 1);

        return response()->json([
            'data' => $products,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $validated = $request->validated();
        $partner = Partner::query()->find($validated['partner_id']);
        if (!$partner->is_supplier) {
            return response()->json([
                'message' => 'Não é Possível Atribuir Um Produto a um Cliente',
            ], 400);
        }
        $newProduct = Product::query()
            ->create($validated);

        return response()->json([
            'message' => 'Produto Adicionado com Sucesso!',
            'product' => $newProduct,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): JsonResponse
    {
        $product->load(['partner:id,name', 'productSales']);

        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(ProductRequest $request, Product $product): JsonResponse
    {
        $validated = $request->validated();
        $partner = Partner::query()->find($validated['partner_id']);
        if (!$partner->is_supplier) {
            return response()->json([
                'message' => 'Não é Possível Atribuir Um Produto a um Cliente',
            ], 400);
        }
        $product->updateOrFail($validated);

        return response()->json([
            'message' => 'Produto Atualizado Com Sucesso!',
            'product' => $product,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @throws Throwable
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->deleteOrFail();

        return response()->json([
            'message' => 'Produto Deletado com Sucesso!',
        ]);
    }
}
