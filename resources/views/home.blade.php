@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Welcome to Book Store</h1>
    <p>Browse our collection!</p>

    <a href="{{ route('books.create') }}" class="btn btn-primary">Add New Book</a>
</div>
@endsection

