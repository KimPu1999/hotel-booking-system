<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'success' => true,
    'message' => 'LUXORA API',
    'data' => ['status' => 'ok'],
    'meta' => [],
]));
