<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/debug-user/{id}', function ($id) {
    try {
        throw new Exception('SQL error near users table. DB password: secret123');
    } catch (Exception $e) {
        Log::error('Error pada endpoint /debug-user', [
            'id' => $id,
            'exception' => $e,
        ]);

        return response()->json([
            'error' => 'Internal server error',
            'reference' => 'ERR-001',
        ], 500);
    }
});
