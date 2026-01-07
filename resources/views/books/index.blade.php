<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>蔵書一覧</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        .modal { padding: 20px; border-radius: 8px; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <h1>蔵書一覧</h1>

    <table>
        <thead>
            <tr>
                <th>タイトル</th>
                <th>価格</th>
                <th>概要</th>
            </tr>
        </thead>
        <tbody>
            {{-- Bladeのループ処理 (foreach) --}}
            @foreach ($allBooks as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->price }}円</td>
                    <td>{{ $book->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>