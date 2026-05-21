<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::fallback(
    fn () => response()->json([
        'message' => 'Rota Não Encontrada!',
    ], 404));
// Autenticação
Route::prefix('/v1/auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

// Rotas com Proteção de Middleware
Route::middleware(['apiAuth', 'api'])->prefix('v1')->group(function () {
    // Rota de Logout
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Parceiros
    Route::apiResource('/partners', PartnerController::class);
    // Produtos
    Route::apiResource('/products', ProductController::class);
    // Movimentações de Estoque (Entrada e Saída)
    Route::apiResource('/movements', EntryController::class);
    // Módulo Financeiro (pagamentos e recebimentos)
    Route::get('/payments/summary', [PaymentController::class, 'summary']);
    Route::apiResource('/payments', PaymentController::class);

    Route::get('/receipts/summary', [ReceiptController::class, 'summary']);
    Route::apiResource('/receipts', ReceiptController::class)->except(['summary']);

    // Módulo de RH (controle de Funcionários)
    Route::get('/employees/options', [EmployeeController::class, 'options']);
    Route::apiResource('/employees', EmployeeController::class);
    Route::apiResource('/payslips', PayslipController::class);

    // Módulo de Pedidos/Vendas
    Route::get('/sales/summary', [SaleController::class, 'summary']);
    Route::apiResource('/sales', SaleController::class);

    // Saldo do Mês
    Route::get('/cash-flow/balance', BalanceController::class);
});
