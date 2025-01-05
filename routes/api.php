<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\ChartOfAccount;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\OtherAccountController;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/sign-in', [UsersController::class, 'apiLogin']);

Route::middleware(['auth:sanctum','access'])->group(function () {
    //charts of account routes 
    Route::controller(ChartOfAccount::class)
    ->prefix('chartsofaccount')
    ->group(function(){
        Route::post('listing','listing')->name('charts.read');
        Route::post('store','store')->name('charts.create');
        Route::post('delete','destroy')->name('charts.delete');
        Route::post("get-sub-contacts",'getSubAccounts')->name('charts.read');
    });
    Route::controller(ContactController::class)
    ->prefix('contacts')
    ->group(function(){
        Route::post('store','store')->name('contacts.create');
        Route::post('listing','listing')->name('contacts.read');
        Route::post('listing-embroidery-vendors','emblisting')->name('contacts.read');
        Route::post('type/store','TypeStore')->name('contactsType.create');
    });

    Route::controller(ReportController::class)
    ->prefix('reports')
    ->group(function(){
        Route::post('listing-accounts','chartOfAccounts')->name('reports.index');
        Route::post('listing-accounts/{id}','accountListingDetail')->name('reports.read');
        Route::get('create','create');
    });
    
    Route::controller(OtherAccountController::class)
    ->prefix('other-account')
    ->group(function(){
        Route::post('store','store')->name('other-account.create');
        Route::post('listing','listing')->name('other-account.read');
    });

    
    Route::controller(ProductionController::class)
    ->prefix('production')
    ->group(function(){
        Route::post('getFormData','getFormData')->name('production.create');
        Route::post('store','store')->name('production.create');
        Route::post('calculateQty','calculateQty')->name('production.create');
        Route::post('listing','listing')->name('production.create');
        Route::post('getProductByKariger/{id}','getProductByKariger')->name('production.create');
        Route::post('getLabourChargesByProduct/{id}','getLabourChargesByProduct')->name('production.create');
        Route::post('receive','receive')->name('production.create');
        Route::post('ledger/{id}','productLedger')->name('production.create');

        Route::post('productionStore','productionStore')->name('production.create');
        
    });
    Route::controller(IssueController::class)
    ->prefix('issue')
    ->group(function(){
        Route::post('material-store','issueStore')->name('issue.material');
        Route::post("issued-m-kv-listing",'issuekvListing')->name('issue.material');
        Route::post("receive-m-kv-listing-design",'receivekvListingdesign')->name('issue.material');
        Route::post("issuekvDetailListing/{pro}/{vid}",'issuekvDetailListing')->name('issue.material');
        Route::post("receivekvDetailListing/{pro}/{vid}",'receivekvDetailListing')->name('issue.material');
        Route::post('issueOpening','issueOpening')->name('issue.material');
    });

    Route::controller(SaleController::class)
    ->prefix('sale')
    ->group(function(){
        Route::post('listing','listing')->name('sale.list');
        Route::post('store','store')->name('sale.create');
    });


    // roles routes
    Route::post('/roles-read', [RolePermissionController::class, 'getRoles'])->name('roles.read');
    Route::post('/roles', [RolePermissionController::class, 'storeRole'])->name('roles.create');
    // Users management route
    Route::post('/users', [UsersController::class, 'Listing'])->name('user.read');
    Route::post('user-create', [RegisteredUserController::class, 'saveUser'])->name('user.create');
    Route::post('/permissions', [RolePermissionController::class, 'storePermission'])->name('permissions.store');
    Route::get('/permissions-listing', [RolePermissionController::class, 'getPermissions'])->name('permissions.read');
    Route::post('/assign-role', [RolePermissionController::class, 'assignRole'])->name('roles.assign');

   
});
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/get-user', [UsersController::class, 'getUser'])->name('user.get');
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
