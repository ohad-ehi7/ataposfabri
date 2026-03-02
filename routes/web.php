<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\ExchangeCurrencyController;
use App\Http\Controllers\Admin\ExchangeRateController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\NotificationsController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\PurchaseReturnController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\SaleReturnController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\Admin\StationController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\Admin\ProductionController;
use App\Http\Controllers\Admin\StockMovementController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

Auth::routes();

Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/sale/insert/invoice', [PosController::class, 'insertInvoice']);
Route::get('/settings/fetch', [PosController::class, 'fetchedSettings'])->name('settings.fetch');
Route::get('/currency/exchangefetch', [PosController::class, 'fetchExchange'])->name('fetchExchange');
Route::get('/sale/daily-report', [SaleController::class, 'dailyReport'])->name('sale.dailyReport');

Route::group(['middleware' => 'admin'], function () {

    // Dashboard route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/dashboard/filter', [DashboardController::class, 'filterData'])->name('dashboard.filter');
    // Après la route de filtre existante
    Route::get('/dashboard/global', [DashboardController::class, 'getGlobalData'])->name('dashboard.global');
    Route::post('/dashboard/currency', [DashboardController::class, 'getCurrencyData'])->name('dashboard.currency');
    // User routes
    Route::get('/user/add', [UserController::class, 'addUserView'])->name('admin.user.addView');
    Route::post('/user/add-user', [UserController::class, 'addUser'])->name('admin.user.addUser');
    Route::get('user/admin', [UserController::class, 'allAdmin'])->name('admin.user.admins'); // list Adm & SuperAdm (id: 1 & 2)
    Route::get('/user/employee', [UserController::class, 'allEmployee'])->name('admin.user.employee'); // list Simple user `clerks` only (id: 3)
    Route::get('/user/update-status', [UserController::class, 'updateStatus'])->name('admin.user.updateStatus');
    Route::get('/user/delete', [UserController::class, 'deleteUser'])->name('admin.user.deleteUser');
    Route::post('/user/update', [UserController::class, 'updateUser'])->name('admin.user.updateuser');
    Route::post('/user/admAccount', [UserController::class, 'admAccountCheck'])->name('admin.user.admAccountCheck');

    // Profil utilisateur
    Route::get('/user/profile', [UserController::class, 'ShowProfileUser'])->name('admin.user.profile');
    Route::post('/user/update-profile', [UserController::class, 'updateProfile'])->name('admin.user.updateProfile');
    Route::get('/user/change-password', [UserController::class, 'changePassword'])->name('admin.user.changePassword');
    Route::post('/user/update-password', [UserController::class, 'updatePassword'])->name('admin.user.updatePassword');
    Route::get('/user/deleted', [UserController::class, 'deletedUsers'])->name('admin.user.deletedusers');
    Route::post('/user/restore-user/{id}', [UserController::class, 'restoreUser'])->name('admin.user.restoreuser');
    Route::get('/user/deleted/ajax', [UserController::class, 'getDeletedUsers'])->name('admin.user.deleted.ajax');

    // Department routes
    Route::get('/department', [DepartmentController::class, 'index'])->name('admin.department.department');
    Route::post('/department/add', [DepartmentController::class, 'addDepartment'])->name('admin.department.adddepartment');
    Route::post('/department/edit', [DepartmentController::class, 'updateDepartment'])->name('admin.department.updatedepartment');
    Route::delete('/department/delete/{department}', [DepartmentController::class, 'deleteDepartment'])->name('admin.department.deletedepartment');

    // Category routes
    Route::get('/category', [CategoryController::class, 'index'])->name('admin.category.category');
    Route::post('/category/add', [CategoryController::class, 'addCategory'])->name('admin.category.add');
    Route::post('/category/edit', [CategoryController::class, 'updateCategory'])->name('admin.category.edit');
    Route::delete('/category/delete/{category}', [CategoryController::class, 'deleteCategory'])->name('admin.category.delete');

    // // Subcategory routes
    Route::get('/subcategory', [SubCategoryController::class, 'index'])->name('admin.subcategory.subcategory');
    Route::post('/subcategory/add', [SubCategoryController::class, 'addsubCategory'])->name('admin.subcategory.add');
    Route::post('/subcategory/edit', [SubCategoryController::class, 'updateSubCategory'])->name('admin.subcategory.edit');
    Route::delete('/subcategory/delete/{subcategory}', [SubCategoryController::class, 'deleteSubCategory'])->name('admin.subcategory.delete');

    // Stock routes
    Route::get('/stock/list', [StockController::class, 'index'])->name('admin.stock.stock');
    Route::get('/stock/list/notify', [StockController::class, 'getStockNotify'])->name('admin.stock.stockNotify');
    Route::post('/stock/edit/{id}', [StockController::class, 'updateStock'])->name('admin.stock.update');
    Route::get('/stock/list/inventory', [StockController::class, 'getStockInventory'])->name('admin.stock.stockInventory');

    // Product routes
    Route::get('/product/list', [ProductController::class, 'index'])->name('admin.product.product');
    Route::get('/product/addView', [ProductController::class, 'addProdView'])->name('admin.product.addView');
    Route::post('/product/add', [ProductController::class, 'addProduct'])->name('admin.product.add');
    Route::get('/product/edit-view/{id}', [ProductController::class, 'editProdView'])->name('admin.product.editView');
    Route::put('/product/update/{id}', [ProductController::class, 'updateProduct'])->name('admin.product.update');
    Route::get('/product/delete/', [ProductController::class, 'deleteProduct'])->name('admin.product.delete');
    Route::get('/products/{product}', [ProductController::class, 'getProduct'])->name('products.get');
    Route::get('/product/barcode-data/{id}', [ProductController::class, 'getProductBarcodeData'])->name('admin.product.barcodeData');
    Route::get('/product/allbarcode', [ProductController::class, 'allBarcode'])->name('admin.product.product_barcode');

    // Service routes
    Route::get('/service', [ServiceController::class, 'index'])->name('admin.service.service');
    Route::post('/service/add', [ServiceController::class, 'addService'])->name('admin.service.add');
    Route::post('/service/edit', [ServiceController::class, 'updateService'])->name('admin.service.edit');
    Route::delete('/service/delete/{service}', [ServiceController::class, 'deleteService'])->name('admin.service.delete');

    // Pos routes
    Route::get('/pos', [PosController::class, 'index'])->name('admin.pos.index');
    Route::get('/show/cash-payment', [PosController::class, 'showCashPaymentModal'])->name('show.cash.payment');
    Route::get('/customers/fetch', [PosController::class, 'fetchedCustomer'])->name('customer.fetch');
    Route::post('/pos/set-currency', [PosController::class, 'setSaleCurrency'])->name('pos.set.currency');
    // Cart route
    Route::get('/cart/allProducts', [PosController::class, 'allProducts'])->name('admin.cart.allProducts');

    // Settings routes
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.setting');
    Route::post('/settings/add', [SettingController::class, 'addSetting'])->name('admin.settings.addSetting');
    Route::put('/settings/update', [SettingController::class, 'updateSetting'])->name('admin.settings.updateSetting');
    Route::post('/settings/deleteLogo', [SettingController::class, 'deleteLogo'])->name('admin.settings.deleteLogo');

    // Backup routes
    Route::get('/backup', [BackupController::class, 'index'])->name('admin.backup.index');
    Route::get('/backup/backup', [BackupController::class, 'createBackup'])->name('admin.backup.create');
    Route::post('/backup/restore', [BackupController::class, 'restoreBackup'])->name('admin.backup.restore');
    Route::delete('/backup/{id}', [BackupController::class, 'deleteBackup'])->name('admin.backup.delete');
    Route::get('/backup/download/{id}', [BackupController::class, 'downloadBackup'])->name('admin.backup.download');


    // Schedule routes (Shift)
    Route::get('/shift', [ShiftController::class, 'index'])->name('admin.schedule.shift');
    Route::post('/shift/addShift', [ShiftController::class, 'addShift'])->name('admin.schedule.addShift');
    Route::post('/shift/editShift', [ShiftController::class, 'editShift'])->name('admin.schedule.editShift');
    Route::get('/shift/delete', [ShiftController::class, 'deleteShift'])->name('admin.schedule.deleteShift');

    // Schedule routes (Schedule)
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('admin.schedule.schedule');
    Route::post('/schedule/setSchedule', [ScheduleController::class, 'setSchedule'])->name('admin.schedule.setSchedule');
    Route::post('/schedule/updateSchedule', [ScheduleController::class, 'updateSchedule'])->name('admin.schedule.updateSchedule');
    // À la place de GET, utilisez DELETE pour la suppression
    Route::delete('/schedule/delSchedule', [ScheduleController::class, 'delSchedule'])->name('admin.schedule.delSchedule');

    // Supplier routes
    Route::get('/supplier', [SupplierController::class, 'index'])->name('admin.supplier.supplier');
    Route::post('/supplier/add', [SupplierController::class, 'add'])->name('admin.supplier.add');
    Route::post('/supplier/edit', [SupplierController::class, 'edit'])->name('admin.supplier.edit');
    Route::get('/supplier/delete', [SupplierController::class, 'deleteSupplier'])->name('admin.supplier.delete');

    // Report route
    Route::get('/report', [ReportController::class, 'index'])->name('admin.report.report');
    Route::get('/register', [ReportController::class, 'registerReport'])->name('admin.report.register');
    Route::get('/purchase-sale', [ReportController::class, 'purchaseSaleReport'])->name('admin.report.purchase_sale');
    Route::get('/supplier-customer', [ReportController::class, 'supplierCustomerReport'])->name('admin.report.supplier_customer');
    Route::get('/product-currency', [ReportController::class, 'productCurrencyReport'])->name('admin.report.product_currency');

    Route::get('/activity-log', [ReportController::class, 'activityLog'])->name('admin.report.activity_log');

    // Sales routes
    Route::get('/sale', [SaleController::class, 'index'])->name('admin.sale.sale');
    Route::delete('/sale/delete/{sale}', [SaleController::class, 'deleteSale'])->name('admin.sale.delete');

    // Sale Return routes
    Route::get('/salereturn', [SaleReturnController::class, 'index'])->name('admin.sale.salereturn');
    Route::post('/salereturn/add', [SaleReturnController::class, 'addSaleReturn'])->name('admin.sale.salereturnadd');
    Route::get('/salereturn/sales-for-returns', [SaleReturnController::class, 'getSalesForReturns'])->name('admin.sales.get-for-returns');
    Route::get('/salereturn/sale-details/{saleId}', [SaleReturnController::class, 'getSaleDetails'])->name('admin.sale.return.details');
    Route::post('/salereturn/updatesalereturn', [SaleReturnController::class, 'updateSaleReturn'])->name('admin.sale.salereturnupdate');
    Route::post('/salereturn/delete', [SaleReturnController::class, 'delSaleReturn'])->name('admin.salereturn.del');
    Route::get('/salereturn/sale-return-details/{returnId}', [SaleReturnController::class, 'getSaleReturnDetails'])->name('admin.sale.return.details');

    // Purchase routes
    Route::get('/purchase/purchase', [PurchaseController::class, 'index'])->name('admin.purchase.purchase');
    Route::post('purchase/add', [PurchaseController::class, 'addPurchase'])->name('admin.purchase.add');
    Route::post('/purchase/update', [PurchaseController::class, 'update'])->name('admin.purchases.update');
    Route::delete('purchase/delete/{purchase}', [PurchaseController::class, 'deletePurchase'])->name('admin.purchase.delete');
    Route::post('/purchase/{purchase}/mark-as-paid', [PurchaseController::class, 'markAsPaid'])->name('admin.purchase.markAsPaid');

    // Expense routes
    Route::get('/expense', [ExpenseController::class, 'index'])->name('admin.expense.expense');
    Route::post('/expense/add', [ExpenseController::class, 'addExpense'])->name('admin.expense.add');
    Route::post('/expense/edit', [ExpenseController::class, 'updateExpense'])->name('admin.expense.edit');
    Route::delete('/expense/delete/{expense}', [ExpenseController::class, 'deleteExpense'])->name('admin.expense.delete');
    Route::post('/expenses/check-balance', [ExpenseController::class, 'checkBalance'])->name('expenses.check-balance');

    // Purchase Return routes
    Route::get('/purchasereturn', [PurchaseReturnController::class, 'index'])->name('admin.purchase.purchasereturn');
    Route::get('purchase/get-purchase-details/{id}', [PurchaseReturnController::class, 'getPurchaseDetails'])->name('admin.purchase.get-details');
    Route::post('purchasereturn/add', [PurchaseReturnController::class, 'addPurchaseReturn'])->name('admin.purchase.purchasereturnadd');
    Route::post('/purchasereturn/update', [PurchaseReturnController::class, 'updatePurchaseReturn'])->name('admin.purchase.purchasereturnupdate');
    Route::delete('purchasereturn/delete/{purchaseReturn}', [PurchaseReturnController::class, 'deletePurchaseReturn'])->name('admin.purchaseReturn.delete');

    // Station route
    Route::get('/station/index', [StationController::class, 'index'])->name('admin.station.index');
    Route::post('/station/add', [StationController::class, 'addStation'])->name('admin.station.add');
    Route::post('/station/heartbeat', [StationController::class, 'heartbeat'])->name('heartbeat');
    Route::post('/station/{id}/logout', [StationController::class, 'forceLogout']);
    Route::post('/station/edit', [StationController::class, 'editStation'])->name('admin.station.edit');
    Route::post('/station/station_number', [StationController::class, 'stationSelect'])->name('admin.station.number');

    // Notifications route
    Route::get('/notifications', [NotificationsController::class, 'index'])->name('GlobalNotifications.page');
    Route::get('/notifications/stock', [NotificationsController::class, 'stock'])->name('stockalert');
    Route::get('/notifications/purchase', [NotificationsController::class, 'purchase'])->name('purchasealert');
    Route::get('/fetch/noti', [NotificationsController::class, 'fetch'])->name('notifications.fetch');
    Route::get('/notiread', [NotificationsController::class, 'read'])->name('notifications.read');
    Route::post('/notireadall', [NotificationsController::class, 'readall'])->name('notifications.readall');

    // Customers route
    Route::get('/customer', [CustomerController::class, 'index'])->name('admin.customer.customer');
    Route::post('/customer/add', [CustomerController::class, 'addCustomer'])->name('admin.customer.add');
    Route::get('/customer/del', [CustomerController::class, 'delCustomer'])->name('admin.customer.del');
    Route::post('/customer/upd', [CustomerController::class, 'updCustomer'])->name('admin.customer.edit');
    Route::post('/customer/limit_sale/{id}', [CustomerController::class, 'updCustomerLimitSale'])->name('admin.stock.updCustomerLimitSale');
    Route::get('/customer/details/{customerId}', [CustomerController::class, 'customerDetails'])->name('admin.customer.details');
    Route::post('/update-payment-status/{sale}', [CustomerController::class, 'updatePaymentStatus'])->name('sales.updatePaymentStatus');
    Route::get('/customer/search', [CustomerController::class, 'search'])->name('customer.search');

    // switch Language Route
    Route::get('/switch-locale/{locale}', [LanguageController::class, 'switchLocale'])->name('switch_language');

    // Currency routes

    Route::get('/currency', [CurrencyController::class, 'index'])->name('admin.currency.index');
    Route::post('/currency/add', [CurrencyController::class, 'addCurrency'])->name('admin.currency.add');
    Route::get('/currency/del', [CurrencyController::class, 'delCurrency'])->name('admin.currency.del');
    Route::post('/currency/upd', [CurrencyController::class, 'updCurrency'])->name('admin.currency.upd');
    Route::post('/exchangerate/add', [ExchangeRateController::class, 'addExchange'])->name('admin.exchange.add');
    Route::get('/exchangerate/del', [ExchangeRateController::class, 'delExchange'])->name('admin.exchange.del');
    Route::post('/exchangerate/upd', [ExchangeRateController::class, 'updExchange'])->name('admin.currency.upd');

    // Payroll Routes
    Route::get('/payroll', [PayrollController::class, 'index'])->name('admin.payroll.payroll');
    Route::post('/payroll/add', [PayrollController::class, 'addPayroll'])->name('admin.payroll.add');
    Route::post('/payroll/edit', [PayrollController::class, 'editPayroll'])->name('admin.payroll.edit');
    Route::post('/payroll/delete', [PayrollController::class, 'deletePayroll'])->name('admin.payroll.delete');

    // ======================CHANGE DE DEVISE/ EXCHANGE CURRENCY SECTION ROUTE=====================
    Route::get('/exchangecurrency', [ExchangeCurrencyController::class, 'index'])->name('admin.exchangeCurrency.index');
    Route::post('/exchangecurrency/addexchangecurrency', [ExchangeCurrencyController::class, 'addExchangeCurrency'])->name('admin.settings.addexchangecurrency');
    Route::post('/exchangecurrency/updexchangecurrency', [ExchangeCurrencyController::class, 'updExchangeCurrency'])->name('admin.settings.updexchangecurrency');
    Route::get('/exchangecurrency/delexchangecurrency', [ExchangeCurrencyController::class, 'deleEchangeCurrency'])->name('admin.exchange.delexchangecurrency');
    Route::get('exchangecurrency/fetchrate', [ExchangeCurrencyController::class, 'fetchRate'])->name('admin.exchangeCurrency.ratefetch');

    // ======================Documentation route SECTION ROUTE=====================

    Route::get('/documentation', [DocumentationController::class, 'index'])->name('admin.settings.documentation');

    // ======================FABRICATION MODULE ROUTES=====================
    
    // Unités de mesure - Format simple (comme category)
    Route::get('/fabrication/units', [UnitController::class, 'index'])->name('admin.fabrication.units.index');
    Route::post('/fabrication/units/add', [UnitController::class, 'store'])->name('admin.fabrication.units.store');
    Route::post('/fabrication/units/edit', [UnitController::class, 'update'])->name('admin.fabrication.units.edit');
    Route::delete('/fabrication/units/delete/{unit}', [UnitController::class, 'destroy'])->name('admin.fabrication.units.delete');

    // Ingrédients - Format simple
    Route::get('/fabrication/ingredients', [IngredientController::class, 'index'])->name('admin.fabrication.ingredients.index');
    Route::post('/fabrication/ingredients/add', [IngredientController::class, 'store'])->name('admin.fabrication.ingredients.store');
    Route::post('/fabrication/ingredients/edit', [IngredientController::class, 'update'])->name('admin.fabrication.ingredients.edit');
    Route::delete('/fabrication/ingredients/delete/{ingredient}', [IngredientController::class, 'destroy'])->name('admin.fabrication.ingredients.delete');

    // Recettes - Format simple
    Route::get('/fabrication/recipes', [RecipeController::class, 'index'])->name('admin.fabrication.recipes.index');
    Route::post('/fabrication/recipes/add', [RecipeController::class, 'store'])->name('admin.fabrication.recipes.store');
    Route::post('/fabrication/recipes/edit', [RecipeController::class, 'update'])->name('admin.fabrication.recipes.edit');
    Route::delete('/fabrication/recipes/delete/{recipe}', [RecipeController::class, 'destroy'])->name('admin.fabrication.recipes.delete');
    Route::get('/fabrication/recipes/available-ingredients', [RecipeController::class, 'getAvailableIngredients'])->name('admin.fabrication.recipes.available-ingredients');
    Route::get('/fabrication/recipes/recipes-for-production', [RecipeController::class, 'getRecipesForProduction'])->name('admin.fabrication.recipes.for-production');
    Route::get('/fabrication/recipes/recipe-by-name', [RecipeController::class, 'getRecipeByName'])->name('admin.fabrication.recipes.by-name');

    // Productions - Format simple
    Route::get('/fabrication/productions', [ProductionController::class, 'index'])->name('admin.fabrication.productions.index');
    Route::get('/fabrication/productions/create', [ProductionController::class, 'create'])->name('admin.fabrication.productions.create');
    Route::post('/fabrication/productions/store', [ProductionController::class, 'store'])->name('admin.fabrication.productions.store');
    Route::get('/fabrication/productions/{production}', [ProductionController::class, 'show'])->name('admin.fabrication.productions.show');
    Route::get('/fabrication/productions/recipe-details', [ProductionController::class, 'getRecipeDetails'])->name('admin.fabrication.productions.recipe-details');
    Route::delete('/fabrication/productions/delete/{production}', [ProductionController::class, 'destroy'])->name('admin.fabrication.productions.delete');


    // Mouvements de stock - Format simple
    Route::get('/fabrication/stock-movements', [StockMovementController::class, 'index'])->name('admin.fabrication.stock_movements.index');
    Route::get('/fabrication/stock-movements/create', [StockMovementController::class, 'create'])->name('admin.fabrication.stock_movements.create');
    Route::post('/fabrication/stock-movements/store', [StockMovementController::class, 'store'])->name('admin.fabrication.stock_movements.store');
    Route::get('/fabrication/stock-movements/{stockMovement}', [StockMovementController::class, 'show'])->name('admin.fabrication.stock_movements.show');
    Route::delete('/fabrication/stock-movements/delete/{stockMovement}', [StockMovementController::class, 'destroy'])->name('admin.fabrication.stock_movements.delete');
    Route::get('/fabrication/stock-movements/products', [StockMovementController::class, 'getProducts'])->name('admin.fabrication.stock_movements.products');
    Route::get('/fabrication/stock-movements/ingredients', [StockMovementController::class, 'getIngredients'])->name('admin.fabrication.stock_movements.ingredients');
});

