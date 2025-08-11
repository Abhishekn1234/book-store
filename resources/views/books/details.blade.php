@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $book->title }}</h2>
    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>Price:</strong> ₹{{ $book->price }}</p>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to list</a>
</div>
@endsection
