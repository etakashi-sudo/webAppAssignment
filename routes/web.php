<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $message = "PHPの学習を始めます！現在は " . date('Y-m-d H:i:s') . " です。";
    return $message;
});
// http://localhost/test にアクセスした時の処理
Route::get('/test', function () {
    return 'これはテストページです';
});
Route::get('/hello', function () {
    // 'hello' という名前の Blade に、データを渡して表示せよ
    return view('hello', ['name' => 'Next.js経験者']);
});


// URL '/books' にアクセスしたら、BookControllerの index メソッドを動かす
Route::get('/books', [BookController::class, 'index']);

// URL '/books/1' のようにID付きでアクセスした場合
Route::get('/books/{id}', [BookController::class, 'show']);