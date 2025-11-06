<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Book;
use App\Http\Controllers\Order;


Route::get('/',function (){
    return response()->json(231);
});
Route::post('/book/addBook',[Book\IndexController::class,'addBook']);
Route::get('/book/ShowInventor',[Book\IndexController::class,'getAllBooks']);
Route::put('/book/update/{id}',[Book\IndexController::class,'updateBook']);
Route::delete('book/{id}', [Book\IndexController::class, 'deleteBook']);

Route::prefix('/order')->group(function (){
    Route::post('/add', [Order\IndexController::class, 'addOrder']);
    Route::put('/updateStatus/{id}', [Order\IndexController::class, 'updateOrderStatus']);
    Route::get('/{id}', [Order\IndexController::class, 'getOrderById']);
});
//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');
