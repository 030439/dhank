<?php


use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OtherAccountController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\FinishController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\KarahiController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\FinishProductController;
use App\Http\Controllers\ReportController;


use App\Http\Controllers\ChartOfAccount;
use App\Http\Controllers\LogController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/',[DashboardController::class,'index'])->name('dashboard.index');
    Route::post('upload/bilk',[DashboardController::class,'bulk'])->name('bulk.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/roles', [RolePermissionController::class, 'index'])->name('roles.index');
    Route::get('/permissions', [RolePermissionController::class, 'permissions'])->name('permissions.index');
    Route::get('/permissions-list', [RolePermissionController::class, 'permissionsList'])->name('permissions.list');
    Route::get('/users', [UsersController::class, 'index'])->name('users.index');
    Route::get('/logs', [LogController::class,'index'])->middleware('auth');
    Route::get("issue-material-detail/{id}/{sid}",[IssueController::class,'materialDetail']);
    Route::get("receive-material-detail/{id}/{sid}",[IssueController::class,'receiveDetail']);
    //Charts of account
    Route::controller(ChartOfAccount::class)
    ->prefix('charts-of-account')
    ->group(function(){
        Route::get('list','index')->name('charts.index');
        Route::get('create','create');
        Route::post('parent-account/{id}','parentAccount');
       
    });
    //contacts managment
    Route::controller(ContactController::class)
    ->prefix('contacts')
    ->group(function(){
        Route::get('list','index')->name('contacts.index');
        Route::get('type','type')->name('contactsType.index');
        Route::get('add-type','addtype')->name('contactsType.read');
        Route::get('create','create');
        Route::post('parent-account/{id}','parentAccount');
        Route::post('parent-account-for-type/{id}','parentAccountType');
        Route::post('get-karachi-vendors','getKarachiVendors');
    });
    //other accounts
    Route::controller(OtherAccountController::class)
    ->prefix('other-account')
    ->group(function(){
        Route::get('list','index')->name('other-account.index');
        Route::get('create','create');
    });

    //report controller routes
    Route::controller(ReportController::class)
    ->prefix('reports')
    ->group(function(){
        Route::get('account','index')->name('reports.index');
        Route::get('create','create');
        Route::get('account-detail/{id}','accountDetail')->name('reports.index');
    });

    Route::controller(SetupController::class)
    ->prefix('setup')
    ->group(function(){
        
        Route::get('units','units')->name('unit.index');
        Route::get('getunits','getunits');
        Route::get("get-unit-by-item/{id}","getUnitByItem");
        Route::get('expense','expense')->name('expense.index');
        Route::post('expense-category','expCatStore')->name('expense-category');
        Route::post('unit','unitStore')->name('unit.store');
        Route::get('machines','getmachines')->name('machine.index');
        Route::get('designs','getDesigns')->name('machine.designs');
        Route::post('machine','machineStore')->name('machine.delete');
        Route::post('design','designStore')->name('machine.store');
    });

    // Route::controller(FinishProductController::class)
    // ->prefix('finish-products')
    // ->group(function(){
        
    //     Route::get('list','index')->name('finish-product.index');
    //     Route::get('getunits','getunits');
    //     Route::post('expense-category','expCatStore')->name('expense-category');
    //     Route::post('unit','unitStore')->name('unit.store');
    //     Route::get('machines-and-designs','machinesAndDesigns')->name('machine.index');
    //     Route::post('machine','machineStore')->name('machine.delete');
    //     Route::post('design','designStore')->name('machine.store');
    // });

    //inventory management
    Route::controller(InventoryController::class)
    ->prefix('inventory')
    ->group(function(){
        Route::get('list','index')->name('inventory.index');
        Route::post('listing','listing')->name('inventory.read');
        Route::get('add-inventory','create')->name('inventory.write');
        Route::post('store','store')->name('inventory.create');
        Route::post('get-inventory-products-type','getInventoryProductsType');
        Route::post('get-inventory-item-by-type','getInventoryProductsByType');
        Route::post("get-inventory-item-qty","getInventoryItemQty");
        Route::post("get-machines","getMachines");

        Route::post('get-inventory-item-by-type-for-sale','getInventoryProductsByTypeForSale');
    });
    //Finish Products controller
    Route::controller(FinishController::class)
    ->prefix('finish-products')
    ->group(function(){
        Route::get('list','index')->name('finish-products.index');
        Route::get('formula','formula')->name('finish-product.formula');
        Route::post('listing','listing')->name('finish-products.read');
        Route::get('add','create')->name('finish-products.write');
        Route::post('store','store')->name('finish-products.create');
        Route::post('formula/store','formulaStore')->name('finish-products.create');
        Route::post('get-inventory-products','getInventoryProducts');
    });
    Route::controller(IssueController::class)
    ->prefix('issue')
    ->group(function(){
        Route::get('material','material');
        Route::post('listing','listing');
        Route::get('add','create');
        Route::post('store','store');
        Route::post('receiveStore','receiveStore');
        Route::get('receive','receive')->name('issue.read');
    });

    Route::controller(ProductionController::class)
    ->prefix('production')
    ->group(function(){
        Route::get('index','index')->name('production.index');
        Route::post('listing','listing');
        Route::get('create','create');
        Route::get('ledger/{id}','ledger');
        Route::post('store','store');
        Route::post('receiveStore','receiveStore');
        Route::get('receive','receive')->name('issue.read');
    });

    Route::controller(DesignController::class)
    ->prefix('designs')
    ->group(function(){
        Route::get('list','index')->name('designs.index');
        Route::post('listing','listing')->name('designs.read');
        Route::get('add','create')->name('designs.write');
        Route::post('store','store')->name('designs.create');
    });
    Route::controller(PurchaseController::class)
    ->prefix('purchase')
    ->group(function(){
        Route::get('list','index')->name('purchase.index');
        Route::post('listing','listing')->name('purchase.read');
        Route::get('create','create')->name('purchase.write');
        Route::post('store','store')->name('purchase.create');
        Route::post('detail-listing','detailListing');
        Route::get('{id}/detail','detail');
    });

    Route::controller(SaleController::class)
    ->prefix('sale')
    ->group(function(){
        Route::get('create','create')->name('sale.create');
        Route::get('list','index')->name('sale.index');
    });
    
    Route::controller(KarahiController::class)
    ->prefix('karahi')
    ->group(function(){
        Route::get('list','index')->name('karahi.index');
        Route::get('design','designReceive')->name('design-receive.index');
        Route::post('listing','listing')->name('karahi.read');
        Route::get('add','create')->name('karahi.write');
        Route::post('store','store')->name('karahi.create');
        
    });

});




Route::get('language/{locale}', function ($locale) {
    app()->setLocale($locale);
    session()->put('locale', $locale);
    return redirect()->back();
});
Route::get('{any}/language/{locale}', function ($locale) {
    app()->setLocale($locale);
    session()->put('locale', $locale);
    return redirect()->back();
});
require __DIR__.'/auth.php';