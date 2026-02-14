<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'ToDo REST API',
        'version' => '1.0',
        'status' => 'OK'
    ]);
});
