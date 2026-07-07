<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ApiAuthController;
use App\Http\Controllers\API\PostApiController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::controller(ApiAuthController::class)->group(function(){
    Route::post("register","register")->name('api.register');
    Route::post("login","login")->name('api.login');
});

Route::middleware('auth:sanctum')->group(function(){
    Route::controller(PostApiController::class)->group(function(){
        Route::get("posts","index")->name('api.posts');
        Route::post("posts","store")->name('api.posts.store');
        Route::get("posts/{id}","show")->name('api.posts.show');
        Route::put("posts/{id}","update")->name('api.posts.update');
        Route::delete("posts/{id}","destroy")->name('api.posts.destroy');
    });
});