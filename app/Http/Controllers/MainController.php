<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Book;

class MainController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function listBooks()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function bookDetails($id)
    {
        $book = Book::findOrFail($id);
        return view('books.details', compact('book'));
    }


public function fetchGoogleBooks()
{
    $response = Http::get('https://www.googleapis.com/books/v1/volumes?q=laravel');
    $books = $response['items'] ?? [];
    return view('google-books', compact('books'));
}

}
