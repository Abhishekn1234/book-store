@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Book</h2>

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Title:</label>
            <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
        </div>

        <div class="form-group">
            <label>Author:</label>
            <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
        </div>

        <div class="form-group">
            <label>Price:</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ $book->price }}">
        </div>

        <button type="submit" class="btn btn-success">Update Book</button>
        <a href="{{ route('books.list') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
