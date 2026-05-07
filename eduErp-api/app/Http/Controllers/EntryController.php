<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\EntryRequest;
use App\Models\Entry;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class EntryController extends Controller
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
        $entries = Entry::query()
            ->with([
                'product:id,name,partner_id',
                'product.partner:id,name',
            ])
            ->paginate(perPage: $validated['per_page'] ?? 10, page: $validated['page_number'] ?? 1);

        return response()->json([
            'data' => $entries,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws Throwable
     */
    public function store(EntryRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $responseMessage = 'Movimentação Adicionada com Sucesso!';
        $newEntry = DB::transaction(function () use ($validated, &$responseMessage) {
            $quantity = (int)$validated['quantity'];
            $isOutflow = $validated['is_outflow'] ?? false;
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($validated['product_id']);
            if ($isOutflow && $quantity > $product->stock_current) {
                throw ValidationException::withMessages([
                    'quantity' => "Estoque Insuficiente. Estoque Atual: {$product->stock_current}",
                ]);
            }
            $validated['price'] = bcmul((string)$product->price, (string)$validated['quantity'], 2);
            $entry = Entry::query()
                ->create($validated);
            if ($isOutflow) {
                $product->stock_current -= $quantity;
            } else {
                $product->stock_current += $quantity;
            }
            $product->save();
            if ($product->stock_current <= $product->stock_min) {
                $responseMessage = 'Movimentação Adicionada com Sucesso. ATENÇÃO: O ESTOQUE ATINGIU OU ESTÁ ABAIXO DO LIMITE MÍNIMO';
            }

            return $entry;
        });

        return response()->json([
            'message' => $responseMessage,
            'movement' => $newEntry,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Entry $movement): JsonResponse
    {
        $movement->load([
            'product:id,name,partner_id',
            'product.partner:id,name',
        ]);

        return response()->json($movement);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(EntryRequest $request, Entry $movement): JsonResponse
    {
        $validated = $request->validated();
        $responseMessage = 'Movimentação Atualizada com Sucesso!';
        $updatedEntry = DB::transaction(function () use ($validated, $movement, &$responseMessage) {
            // Pega os valores da movimentação antes de ser atualizada
            $oldQuantity = (int)$movement->getOriginal('quantity');
            $wasOutflow = (bool)$movement->getOriginal('is_outflow');
            $oldProductId = $movement->getOriginal('product_id');

            // Mapeia os Valores que vão ser usados para atualizar o registro de movimentação
            $newQuantity = (int)$validated['quantity'];
            $isOutflow = (bool)$validated['is_outflow'] ?? false;
            $newProductId = $validated['product_id'];

            $oldProduct = Product::query()
                ->lockForUpdate()
                ->findOrFail($oldProductId);

            // Se a movimentação antiga era uma Saída, devolve a quantidade ao estoque
            if ($wasOutflow) {
                $oldProduct->stock_current += $oldQuantity;
            } // Senão se era Entrada, remove o que foi adicionado
            else {
                $oldProduct->stock_current -= $oldQuantity;
            }
            $oldProduct->save();

            $productToUpdate = ($oldProductId === $newProductId)
                ? $oldProductId
                : Product::query()->lockForUpdate()->findOrFail($newProductId);

            // Se for uma Saída com quantidade > que o estoque do produto, retorna um erro de validação.
            if ($isOutflow && $newQuantity > $productToUpdate->stock_current) {
                throw ValidationException::withMessages([
                    'quantity' => "Estoque Insuficiente. Estoque Atual: {$productToUpdate->stock_current}",
                ]);
            }

            // Faz a modificação de estoque, se for sáida ou se for entrada
            if ($isOutflow) {
                $productToUpdate->stock_current -= $newQuantity;
            } else {
                $productToUpdate->stock_current += $newQuantity;
            }
            $productToUpdate->save();

            // Salva as alterações na movimentação
            $validated['price'] = bcmul((string)$productToUpdate->price, (string)$validated['quantity'], 2);
            $movement->update($validated);

            // Válida se bateu no estoque mínimo
            if ($productToUpdate->stock_current <= $productToUpdate->stock_min) {
                $responseMessage = 'Movimentação Adicionada com Sucesso. ATENÇÃO: O ESTOQUE ATINGIU OU ESTÁ ABAIXO DO LIMITE MÍNIMO';
            }

            return $movement;
        });

        return response()->json([
            'message' => $responseMessage,
            'movement' => $updatedEntry,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @throws Throwable
     */
    public function destroy(Entry $movement): JsonResponse
    {
        DB::transaction(function () use ($movement) {
            $quantity = $movement->quantity;
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($movement->product_id);
            if ($movement->is_outflow) {
                $product->stock_current += $quantity;
            } else {
                $product->stock_current -= $quantity;
            }
            $product->save();
            $movement->delete();
        });

        return response()->json([
            'message' => 'Entrada Deletada com Sucesso!',
        ]);
    }
}
