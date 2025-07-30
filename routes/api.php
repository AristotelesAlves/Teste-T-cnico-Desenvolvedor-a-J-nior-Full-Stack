<?php

    use Illuminate\Support\Facades\Route;
    use Illuminate\Http\Request;
    
    Route::get('/router', function () {
        return response()->json(['message' => 'Rota funcionando!']);
    });