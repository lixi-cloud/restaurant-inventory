<?php
Route::prefix('v1')->group(function () {
    Route::apiResource('categories', 'API\CategoryController');
    Route::apiResource('menu-items', 'API\MenuItemController');
    Route::apiResource('ingredients', 'API\IngredientController');
    Route::apiResource('orders', 'API\OrderController');
    
    Route::post('orders/{order}/deliver', 'API\OrderController@deliver');
    Route::get('dashboard/stats', 'API\DashboardController@stats');
    Route::get('reports/daily', 'API\ReportController@daily');
    Route::get('reports/monthly', 'API\ReportController@monthly');
});