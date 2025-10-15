<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Add New Book</h1>

<form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
    @csrf

    <div>
        <label for="title">Book Title:</label>
        <input type="text" name="title" id="title" required>
    </div>

    <div>
        <label for="author_id">Author:</label>
        <select name="author_id" id="author_id" required>
            @foreach($authors as $author)
                <option value="{{ $author->id }}">{{ $author->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="genre_id">Genre:</label>
        <select name="genre_id" id="genre_id" required>
            @foreach($genres as $genre)
                <option value="{{ $genre->id }}">{{ $genre->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="subject_id">Subject:</label>
        <select name="subject_id" id="subject_id" required>
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="file">Book File (PDF or EPUB):</label>
        <input type="file" name="file" id="file" required>
    </div>

    <button type="submit">Add Book</button>
</form>


</body>
</html>