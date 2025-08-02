<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EditController;
use App\Http\Controllers\CreateController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {return view('welcome');});*/



/*user一覧（TOP画面）の表示*/
/*'/'にアクセスされたらgetメソッドによりindexviewを表示するようcontrollerに渡す。*/
Route::get('/',[UserController::class,'index']);

/*編集ページの表示*/
Route::get('/edit/{id}',[EditController::class,'edit']); 
        /*Route::post('/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');のように「ルートに名前を付ける」ことで、ルート名で管理、URL変わっても影響を少なくする記述方法もあり*/

/*編集ページ処理*/
Route::patch('/edit/{id}',[EditController::class,'update']);

/*新規作成ページの表示*/
Route::get('/create',[CreateController::class,'create']);

/*新規作成ページの処理*/
Route::post('/create/users',[CreateController::class,'store']);

/*削除処理*/
Route::delete('/delete/{id}',[UserController::class,'destroy']);