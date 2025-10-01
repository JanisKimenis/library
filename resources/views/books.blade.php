<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
    @foreach ($books as $book)
    <li><p>Title: {{$book->title}}</p>
    <p>Author: {{$book->author}}</p>
    <p>ID: {{$book->id+1}}</p></li>
    @endforeach
</ul>
</body>
</html>