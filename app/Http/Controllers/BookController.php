<?php

namespace App\Http\Controllers;

use App\Models\Book; // 作成したModelをインポート
use Illuminate\Http\Request;



class BookController extends Controller
{
public function index()
{
    // DBから全件取得（Modelの静的メソッド）
    $books = Book::all(); 

    // view('ディレクトリ名.ファイル名', [連想配列])
    return view('books.index', ['allBooks' => $books]);
}

    // 詳細画面用
    public function show($id)
    {
        // SQL: SELECT * FROM books WHERE id = $id LIMIT 1;
        $book = Book::findOrFail($id); 
        
        return view('books.show', compact('book'));
    }

    public function store(Request $request)
    {
        // 1. バリデーション（C++やTSなら型チェックをする部分）
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        // 2. 保存（Modelの $fillable 設定が効いているので、createメソッドで一気に保存可能）
        Book::create($validated);

        // 3. 一覧画面にリダイレクトして、メッセージを表示
        return redirect('/books')->with('status', '本を登録しました！');
    }
}