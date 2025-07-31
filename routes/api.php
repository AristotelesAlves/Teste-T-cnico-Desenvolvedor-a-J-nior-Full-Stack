<?php

    use Illuminate\Support\Facades\Route;
    use Illuminate\Http\Request;
    use App\Http\Controllers\DepartmentsController;
    
    Route::get('/teste', function () {
        return response()->json(['message' => 'Rota funcionando!']);
    });


    Route::apiResource('departments', DepartmentsController::class);
