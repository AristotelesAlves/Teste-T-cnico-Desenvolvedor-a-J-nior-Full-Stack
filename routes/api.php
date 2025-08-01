<?php

    use Illuminate\Support\Facades\Route;
    use Illuminate\Http\Request;
    use App\Http\Controllers\DepartmentsController;
    use App\Http\Controllers\ItemsController;
    
    Route::get('/teste', function () {
        return response()->json(['message' => 'Rota funcionando!']);
    });


    Route::apiResource('departments', DepartmentsController::class);
    Route::patch('/departments/{id}/status',[DepartmentsController::class, 'updateStatus']);
    Route::apiResource('items', ItemsController::class);
