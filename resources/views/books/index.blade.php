@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<style>
    .page-title {
        margin-bottom: 20px;
        font-weight: bold;
        color: #333;
        border-bottom: 2px solid #007bff;
        padding-bottom: 5px;
    }

    .btn-action {
        margin-right: 5px;
    }

    .card {
        border: none;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 6px 18px rgba(0,0,0,0.15);
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: bold;
        color: #007bff;
    }

    .card-text {
        color: #555;
        font-size: 0.9rem;
    }

    .price {
        color: green;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .search-form input {
        border-radius: 20px;
        padding-left: 15px;
        margin-right: 5px;
    }

    .search-form button {
        border-radius: 20px;
    }

    .top-buttons {
        margin-bottom: 20px;
    }
</style>

<div class="container">
    <h2 class="page-title">📚 All Books</h2>

    <div class="top-buttons">
        <a href="{{ route('books.create') }}" class="btn btn-success">
            <i class="glyphicon glyphicon-plus"></i> Add New Book
        </a>
        <a href="{{ route('weather') }}" class="btn btn-info">
            <i class="glyphicon glyphicon-cloud"></i> Get Weather
        </a>
    </div>

    <form action="{{ route('books.search') }}" method="POST" class="form-inline mb-3 search-form">
        @csrf
        <div class="form-group">
            <input type="text" name="query" class="form-control" placeholder="🔍 Search Google Books..." required>
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="glyphicon glyphicon-search"></i> Search
        </button>
    </form>

    <div class="row">
        @if(isset($books) && count($books) > 0)
            @foreach($books as $book)
            <div class="col-md-3 col-sm-6">
                <div class="card p-3 mb-5"> <!-- Increased margin bottom here -->
                    <div class="card-body">
                        <h5 class="card-title">{{ $book['title'] ?? $book->title }}</h5>
                        <p class="card-text">Author: {{ $book['author'] ?? $book->author }}</p>
                        @if(isset($book['price']))
                            <p class="price">₹{{ $book['price'] }}</p>
                        @endif

                      <div class="btn-group">
    @if(isset($book['link']))
        <a href="{{ $book['link'] }}" target="_blank" class="btn btn-primary btn-sm btn-action">
            View
        </a>
    @else
        <a href="{{ route('books.details', is_array($book) ? $book['id'] : $book->id) }}" class="btn btn-primary btn-sm btn-action">
            View
        </a>
    @endif

    @php
        $bookId = is_array($book) ? ($book['id'] ?? null) : ($book->id ?? null);
    @endphp

    @if($bookId)
        <a href="{{ route('admin.edit', $bookId) }}" class="btn btn-warning btn-sm btn-action">
            Edit
        </a>

        <form action="{{ route('books.destroy', $bookId) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Are you sure you want to delete this book?')" class="btn btn-danger btn-sm">
                Delete
            </button>
        </form>
    @endif
</div>

                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    No books found.
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
