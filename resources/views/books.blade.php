<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color:lightblue;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            font-size: 20px;
            line-height: normal;
            letter-spacing:normal;
            color:seagreen;
        }
    </style>
</head>
<body>

<!--Filters-->
<form method ="GET" action="{{ route('books') }}">
<div>
    <label for="author_id">Author</label>
    <select name ="author_id" id ="author_id">
        <option value ="">All</option>
        @foreach($authors as $author)
        <option value ="{{$author->id}}">
        {{$author->name}}
     </option>
     @endforeach
    </select>

    <label for="genre_id">Genre</label>
    <select name ="genre_id" id ="genre_id">
        <option value ="">All</option>
        @foreach($genres as $genre)
        <option value ="{{$genre->id}}">
        {{$genre->name}}
     </option>
     @endforeach
    </select>

    <label for="subject_id">Subject</label>
    <select name ="subject_id" id ="subject_id">
        <option value ="">All</option>
        @foreach($subjects as $subject)
        <option value ="{{$subject->id}}">
        {{$subject->name}}
     </option>
     @endforeach
    </select>

    <button type ="submit">Filter</button>

</div>
</form>

<!--book list-->
@if($books->count())
    <ul>
    @foreach($books as $book)
    <li>
        <strong>{{$book->title}}</strong>
        by {{$book -> author ->name}}
        (Genre:{{$book->genre->name}},
        Subject:{{$book->subject->name}})
    </li>
    @endforeach
    </ul>

    @else
    <p>No books found</p>
    @endif
    

</body>
</html>