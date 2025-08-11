<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
   public function index()
{
   
    $dbBooks = Book::all();

  
    $dbBooksArray = $dbBooks->map(function ($book) {
        return [
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'price' => $book->price,
            'link' => route('books.details', $book->id),
        ];
    });

   
    $apiBooks = $this->fetchGoogleBooks();  

   
    $allBooks = $dbBooksArray->merge($apiBooks);

    return view('books.index', ['books' => $allBooks]);
}


    public function create()
{
    return view('books.create'); 
}


    public function store(Request $request)
    {
        Book::create($request->all());
        return redirect()->route('books.index');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('admin.edit', compact('book'));
    }
    public function search(Request $request)
{
    $query = urlencode($request->input('query'));
    $apiUrl = "https://www.googleapis.com/books/v1/volumes?q={$query}";

    $response = file_get_contents($apiUrl);
    $data = json_decode($response, true);

    $books = [];
    if (isset($data['items'])) {
        foreach ($data['items'] as $item) {
            $books[] = [
                'title' => $item['volumeInfo']['title'] ?? 'No Title',
                'author' => isset($item['volumeInfo']['authors']) ? implode(', ', $item['volumeInfo']['authors']) : 'Unknown',
                'link' => $item['volumeInfo']['infoLink'] ?? '#',
                'price' => $item['saleInfo']['listPrice']['amount'] ?? null
            ];
        }
    }

    return view('books.index', compact('books'));
}

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $book->update($request->all());
        return redirect()->route('books.index');
    }

    public function destroy($id)
    {
        Book::destroy($id);
        return redirect()->route('books.index');
    }
}
