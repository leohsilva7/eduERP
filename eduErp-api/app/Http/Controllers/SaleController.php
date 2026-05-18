<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\Sale;
use Carbon\Carbon;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    #[QueryParameter('page_size', type: 'int', example: 10)]
    #[QueryParameter('page_number', type: 'int', example: 1)]
    public function index(Request $request): JsonResponse
    {
        $pageSize = $request->query('page_size') > 50 ? 50 : $request->query('page_size') ?? 10;
        $pageNumber = $request->query('page_number') ?? 1;
        $sales = Sale::query()
            ->with(['productSales:partner_id,name,code,stock_min,stock_max,stock_current,price'])
            ->select(['sales.id', 'sales.partner_id', 'sales.date_hour', 'sales.price'])
            ->paginate(perPage: $pageSize, page: $pageNumber);

        return response()->json([
            $sales,
        ]);
    }

    public function summary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer'],
            'month' => ['required', 'integer', 'between:1,12'],
            'day' => ['required', 'integer', 'between:1,30'],
        ]);
        $date = Carbon::create($validated['year'], $validated['month'], $validated['day']);
        $startOfDay = $date->startOfDay()->toDateTimeString();
        $endOfDay = $date->clone()->endOfDay()->toDateTimeString();

        $stats = Sale::query()
            ->whereBetween('date_hour', [$startOfDay, $endOfDay])
            ->selectRaw('COUNT(id) as total_sales, COALESCE(SUM(price), 0) as total_price')
            ->first();

        return response()->json([
            'year' => (int) $validated['year'],
            'month' => (int) $validated['month'],
            'day' => (int) $validated['day'],
            'totalPrice' => $stats->total_price,
            'totalSales' => $stats->total_sales,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws Throwable
     */
    public function store(SaleRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $customer = Partner::query()
            ->findOrFail($validated['partner_id']);
        $newSale = DB::transaction(function () use ($validated, $customer) {
            $date = now();
            $productIds = collect($validated['items'])->pluck('product_id')->toArray();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $totalSale = '0.00';
            $pivotData = [];

            foreach ($validated['items'] as $item) {
                $productId = $item['product_id'];
                $quantity = $item['quantity'];

                $product = $products->get($productId);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => "Produto ID {$productId} não encontrado.",
                    ]);
                }
                if ($product->stock_current < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Estoque Insuficiente para o Produto {$product->name}. Atual: {$product->stock_current}",
                    ]);
                }
                $subTotal = bcmul((string) $product->price, (string) $quantity, 2);
                $totalSale = bcadd($totalSale, $subTotal, 2);

                $pivotData[$productId] = [
                    'quantity' => $quantity,
                    'unit_value' => $product->price,
                    'date_hour' => $date,
                ];
                $product->stock_current -= $quantity;
            }
            $sale = Sale::query()
                ->create([
                    'partner_id' => $customer->id,
                    'date_hour' => $date,
                    'price' => $totalSale,
                ]);
            $sale->productSales()->sync($pivotData);
            foreach ($products as $product) {
                $product->save();
            }
            Receipt::query()
                ->create([
                    'sale_id' => $sale->id,
                    'price' => $sale->price,
                    'description' => "Venda Referente a Data: {$date} Para o Cliente {$customer->name}",
                    'date' => $date,
                ]);

            return $sale;
        });

        return response()->json($newSale, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale): JsonResponse
    {
        $sale->load(['productSales']);

        return response()->json($sale);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(SaleRequest $request, Sale $sale): JsonResponse
    {
        $validated = $request->validated();
        $customer = Partner::query()
            ->findOrFail($validated['partner_id']);
        $updatedSale = DB::transaction(function () use ($validated, $sale, $customer) {
            $date = now();
            $receipt = Receipt::query()
                ->lockForUpdate()
                ->where('receipts.sale_id', $sale->id)
                ->firstOrFail();

            $sale->load(['productSales']);

            $oldProductIds = collect($sale->productSales)->pluck('id')->toArray();
            $newProductIds = collect($validated['items'])->pluck('product_id')->toArray();

            $allProductsIds = array_unique(array_merge($oldProductIds, $newProductIds));

            $products = Product::query()
                ->whereIn('id', $allProductsIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            foreach ($sale->productSales as $oldProduct) {
                if ($lockedProduct = $products->get($oldProduct->id)) {
                    $lockedProduct->stock_current += $oldProduct->pivot->quantity;
                }
            }
            $totalSale = '0.00';
            $pivotData = [];

            foreach ($validated['items'] as $item) {
                $productId = $item['product_id'];
                $quantity = $item['quantity'];

                $product = $products->get($productId);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => "Produto ID {$productId} Não Encontrado.",
                    ]);
                }
                if ($product->stock_current < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Estoque Insuficiente para o Produto {$product->name}. Atual: {$product->stock_current}",
                    ]);
                }
                $subtotal = bcmul((string) $product->price, (string) $quantity, 2);
                $totalSale = bcadd($totalSale, $subtotal, 2);

                $pivotData[$productId] = [
                    'quantity' => $quantity,
                    'unit_value' => $product->price,
                    'date_hour' => $date,
                ];

                $product->stock_current -= $quantity;
            }
            $sale->productSales()->sync($pivotData);

            foreach ($products as $product) {
                if ($product->isDirty('stock_current')) {
                    $product->save();
                }
            }
            $sale->update([
                'partner_id' => $customer->id,
                'price' => $totalSale,
                'date_hour' => $date,
            ]);
            $receipt->update([
                'sale_id' => $sale->id,
                'price' => $sale->price,
                'description' => "Venda Referente a Data: {$date} Para o Cliente: {$customer->name}",
                'date' => $date,
            ]);

            return $sale;
        });

        return response()->json([
            'message' => 'Venda Atualizada com Sucesso!',
            'sale' => $updatedSale,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @throws Throwable
     */
    public function destroy(Sale $sale): JsonResponse
    {
        DB::transaction(function () use ($sale) {
            $sale->load(['productSales']);
            $productIds = collect($sale->productSales)->pluck('id')->toArray();

            if (!empty($productIds)) {
                $lockedProducts = Product::query()
                    ->whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');
                foreach ($sale->productSales as $soldProduct) {
                    if ($lockedProduct = $lockedProducts->get($soldProduct->id)) {
                        $lockedProduct->stock_current += $soldProduct->pivot->quantity;
                        $lockedProduct->save();
                    }
                }
            }
            $sale->productSales()->detach();
            $sale->receipt()->delete();
            $sale->delete();
        });

        return response()->json([
            'message' => 'Venda Deletada com Sucesso!',
        ]);
    }
}
