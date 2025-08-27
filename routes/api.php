<?php

use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\ReviewController;
use App\Jobs\ProcessNLP;
use App\Models\Restaurant;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/restaurants', [RestaurantController::class, 'store'])->name('restaurant.store');
Route::get('/restaurants/create', [RestaurantController::class, 'create'])->name('restaurant.create');
Route::post('/restaurants/show/{id}', [RestaurantController::class, 'show'])->name('restaurant.show');
Route::put('/restaurants/update/{id}', [RestaurantController::class, 'update'])->name('restaurant.update');
Route::delete('/restaurants/delete/{id}', [RestaurantController::class, 'delete'])->name('restaurant.delete');


Route::post('/reviews', [ReviewController::class, 'store'])->name('review.store');
// Route::get('/reviews/create',[ReviewController::class,'create'])->name('review.create');
Route::get('/reviews/show/{restaurantId}', [ReviewController::class, 'show'])->name('review.show');
Route::put('/reviews/update/{id}', [ReviewController::class, 'update'])->name('review.update');
Route::delete('/reviews/delete/{id}', [ReviewController::class, 'delete'])->name('review.delete');


Route::get('leaderboard', [LeaderboardController::class])->name('leaderBord');
Route::get('/health', [HealthCheckController::class])->name('health');



//         Route::post('/process-data', function (Request $request) {
           
//             $text = $request->all();
//             return response()->json([
//                 'text'=>$text
//             ]);
            
//         });

//         Route::post('/nlp-results', function (Request $request) {
//             $result=$request->json()->all();
//             dd($result);

//     return response()->json($result);
// });
