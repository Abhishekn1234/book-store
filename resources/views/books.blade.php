<!DOCTYPE html>
<html>
<head>
    <title>Google Books Search</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f6f8;
        }
        .book-card {
            border-radius: 10px;
            background: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 15px;
            height: 100%;
        }
        .book-img {
            max-height: 200px;
            object-fit: contain;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <h1 class="text-center mb-4">📚 Google Books Search</h1>

    <form action="{{ route('books.search') }}" method="GET" class="mb-4">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Enter book title or author" value="{{ $query ?? '' }}">
        <button type="submit" class="btn btn-primary">Search</button>
    </div>
</form>


    @if(session('error'))
        <div class="alert alert-warning">{{ session('error') }}</div>
    @endif

    @isset($books['items'])
        <div class="row g-4">
            @foreach($books['items'] as $book)
                <div class="col-md-4 col-lg-3">
                    <div class="book-card text-center">
                        <img src="{{ $book['volumeInfo']['imageLinks']['thumbnail'] ?? 'https://via.placeholder.com/150' }}" class="book-img img-fluid" alt="Book Cover">
                        <h5>{{ $book['volumeInfo']['title'] ?? 'No Title' }}</h5>
                        <p><strong>Author:</strong> {{ implode(', ', $book['volumeInfo']['authors'] ?? ['Unknown']) }}</p>
                        <a href="{{ $book['volumeInfo']['infoLink'] ?? '#' }}" target="_blank" class="btn btn-sm btn-outline-primary">More Info</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endisset
</div>
</body>
</html>
