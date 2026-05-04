<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\PartnerRequest;
use App\Models\Partner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class PartnerController extends Controller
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
        $partners = Partner::query()
            ->select(['name', 'email', 'document', 'phone_number', 'cep', 'number', 'complement', 'street', 'neighborhood', 'state', 'is_supplier'])
            ->paginate(perPage: $validated['per_page'] ?? 10, page: $validated['page_number'] ?? 1);

        return response()->json([
            'data' => $partners,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PartnerRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $newPartner = Partner::query()
            ->create($validated);

        return response()->json([
            'message' => 'Parceiro Adicionado com Sucesso!',
            'partner' => $newPartner,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Partner $partner): JsonResponse
    {
        if ($partner->is_supplier) {
            $partner->load(['products']);
        }

        return response()->json($partner);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(PartnerRequest $request, Partner $partner): JsonResponse
    {
        $validated = $request->validated();
        $partner->updateOrFail($validated);

        return response()->json([
            'message' => 'Parceiro Atualizado com Sucesso!',
            'partner' => $partner,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @throws Throwable
     */
    public function destroy(Partner $partner): JsonResponse
    {
        $partner->deleteOrFail();

        return response()->json([
            'message' => 'Parceiro Deletado com Sucesso!',
        ]);
    }
}
