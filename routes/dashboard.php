<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

/************************ Dashboard Routes Start ******************************/
Route::group(['middleware'=>'auth'],function(){
    Route::group(['prefix'=>'{language}'],function(){
        Route::group(['prefix'=>'dashboards','as'=>'dashboard.'],function(){
            Route::get('/',[DashboardController::class,'index'])->name('index');
            Route::get('demo-two',[DashboardController::class,'index'])->name('demo_two');
            Route::get('demo-one',[DashboardController::class,'demoOne'])->name('demo_one');
        });
    });    
});
/************************ Dashboard Routes Ends ******************************/