@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Book</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Book Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input type="text" name="author" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price (₹)</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="available" class="form-label">Availability</label>
            <select name="available" class="form-control">
                <option value="1">Available</option>
                <option value="0">Out of stock</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Save Book</button>
    </form>
</div>
@endsection
