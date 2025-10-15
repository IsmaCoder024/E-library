<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use App\Models\Subject;
use Illuminate\Http\Request;

class BookController extends Controller
{
    //
    public function index (Request $request){
        $books = Book::with([
            'author',
            'genre',
            'subject',
            ])

            ->when($request->author_id,fn($query)
            =>$query->where('author_id',$request -> author_id))

            ->when($request->genre_id,fn($query)
            =>$query->where('genre_id',$request -> genre_id))

            ->when($request->subject_id,fn($query)
            =>$query->where('subject_id',$request -> subject_id))

            ->get();

            $authors = Author::all();
            $genres = Genre::all();
            $subjects = Subject::all();

            return view ('books', compact('books','authors','genres','subjects'));


            
    }


    public function store(Request $request){
        
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'author_id' => 'required|exists:authors,id',
        'genre_id' => 'required|exists:genres,id',
        'subject_id' => 'required|exists:subjects,id',
        'file' => 'required|mimes:pdf,epub|max:10000', // Accept only PDF or EPUB files
    ]);

    // Handle the file upload
    if ($request->hasFile('file')) {
        $filePath = $request->file('file')->store('books', 'public');
    }

    // Save book information
    Book::create([
        'title' => $validated['title'],
        'author_id' => $validated['author_id'],
        'genre_id' => $validated['genre_id'],
        'subject_id' => $validated['subject_id'],
        'file_path' => $filePath, // Store the file path
    ]);

    return redirect()->route('books.index')->with('success', 'Book added successfully!');
}

}


