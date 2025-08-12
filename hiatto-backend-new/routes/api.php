<?php


use App\Http\Controllers\CodigoBarrasController;
use App\Http\Controllers\DerivationsController;
use App\Http\Controllers\DetailsProductsController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\magazord\MagazordBarCodeController;
use App\Http\Controllers\Magazord\MagazordDerivationsController;
use App\Http\Controllers\MagazordController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\Magazord\MagazordProductController;
use App\Http\Controllers\Magazord\MagazordMovimentacaoController;
use App\Http\Controllers\Magazord\MagazordPriceController;
use App\Http\Controllers\Magazord\MagazordStockController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;
use App\Models\User;
use App\Services\Magazord\MagazordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;




Route::prefix('v1')->middleware('auth:sanctum')->group(function () {

    // Gerar relatório de estoque (PDF ou XLSX)
    Route::get('/reports/stock-report', [ReportController::class, 'stockReport']);

    // Replicar preços do produto para suas derivações
    Route::post('/products/{productCode}/replicate-price', [ReportController::class, 'replicatePrice']);

    // Buscar e CRUD de detalhes dos produtos
    Route::middleware('permission:products_create|products_update|products_delete|products_view|products_view_any')
        ->group(function () {
            // CRUD completo para detalhes dos produtos
            Route::resource('details-products', DetailsProductsController::class)->except(['create', 'edit'])->parameters(['details-products' => 'product_code']);

            // Rotas específicas para buscar preço de custo e código de barras
            Route::get('/productsDetails/{product_code}/cost-price', [DetailsProductsController::class, 'getCostPrice']);
            Route::get('/productsDetails/{product_code}/barcode', [DetailsProductsController::class, 'getBarcode']);
        });


    //Buscar produtos por nome
    Route::get('/produto/nome', [MagazordBarCodeController::class, 'buscarProdutoPorNome']);

    // Buscar produtos por código
    Route::get('/site/produto', [MagazordBarCodeController::class, 'buscarProdutoPorNome']);

    // Informações do usuário autenticado
    Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
        return response()->json($request->user());
    });

    // Perfis
    Route::resource('perfis', RoleController::class)->except(['create', 'edit'])->parameters(['perfis' => 'id']);

    // Código de barras
    Route::get('/codigo', [CodigoBarrasController::class, 'index']);

    // Produtos
    Route::middleware('permission:products_create|products_update|products_delete|products_view|products_view_any')
        ->group(function () {
            Route::resource('products', MagazordProductController::class)->except(['create', 'edit'])->parameters(['products' => 'code_product']);
        });

    Route::post('/estoque', [StockController::class, 'store']);
    Route::get('/search', [StockController::class, 'searchProducts']);
    Route::get('/search/{code_product}', [StockController::class, 'searchProducts']);

    // Pedidos
    Route::middleware('permission:orders_create|orders_update|orders_delete|orders_view|orders_view_any')
        ->group(function () {
            Route::resource('Order', OrdersController::class)->except(['create', 'edit'])->parameters(['orders' => 'code_order']);
        });

    // Estoque
    Route::middleware('permission:orders_create|orders_update|orders_delete|orders_view|orders_view_any')
        ->group(function () {
            Route::resource('stock', MagazordStockController::class)->except(['create', 'edit'])->parameters(['stock' => 'code_stock']);
        });

    //Listar Permissões
    Route::get('/permissions', function () {
        $permissions = User::find(auth()->user()->id)->getAllPermissions();
        return response()->json($permissions);
    })->name('permissoes');

    // Preços
    Route::middleware('permission:prices_create|prices_update|prices_delete|prices_view|prices_view_any')
        ->group(function () {

            Route::resource('prices', MagazordPriceController::class)->except(['create', 'edit'])->parameters(['prices' => 'code_price']);
        });

    // Usuários
    Route::middleware('permission:users_create|users_update|users_delete|users_view|users_view_any')
        ->group(function () {
            Route::resource('usuarios', UserController::class)->except(['create', 'edit'])->parameters(['usuario' => 'id']);
        });


    // Movimentações
    Route::middleware('permission:movimentations_create|movimentations_update|movimentations_delete|movimentations_view|movimentations_view_any')
        ->group(function () {

            Route::resource('movimentations', MovementController::class)->except(['create', 'edit'])->parameters(['movimentations' => 'id']);
        });

    // Derivações
    Route::middleware('permission:derivations_create|derivations_update|derivations_delete|derivations_view|derivations_view_any')
        ->group(function () {
            Route::get('derivacoes', [MagazordDerivationsController::class, 'index']);
            Route::get('{code}/derivacoes', [MagazordDerivationsController::class, 'showAll']);
            Route::get('{code}/derivacoes/{codeDerivation}', [MagazordDerivationsController::class, 'show']);
            Route::post('{code}/derivacoes', [MagazordDerivationsController::class, 'store']);
            Route::put('{code}/derivacoes/{codeDerivation}', [MagazordDerivationsController::class, 'update']);
            Route::delete('{code}/derivacoes/{codeDerivation}', [MagazordDerivationsController::class, 'destroy']);
        });

    // Magazord
    Route::prefix('magazord')->group(function () {
        Route::get('/{resources}/{id?}', [MagazordController::class, 'accessApiMagazordGet'])
            ->where('resources', 'marca|produtos|unidadeMedida|loja|categoria|caracteristica|ncm|cest|situacao-tributaria-PIS|situacao-tributaria-COFINS|produto|estoque-movimentacao-listar');
    });
});

Route::prefix('v1')->middleware('guest')->group(function () {
    Route::post('/login', [LoginController::class, 'login'])->name('login');
});
