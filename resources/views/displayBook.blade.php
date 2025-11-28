@extends('adminlayout.default')
@section('content')

<style>
.container-grid {
    margin-top: 100px;
    margin-left: auto;
    margin-right: auto;
    width: 90%;
}

.card {
    margin-bottom: 30px;
    text-align: center;
}

.card img {
    height: 200px;
    object-fit: cover;
}

.card-title {
    font-size: 1.1rem;
    font-weight: bold;
}

.card-text {
    font-size: 0.9rem;
}

.card-actions a {
    margin: 2px;
}
</style>

<div class="container-grid">
    <h2 class="text-center text-primary mb-4">Display All Books</h2>

    <div class="row">
        @foreach ($books as $book)
        <div class="col-md-3 col-sm-6">
            <div class="card h-100">
                <img src="{{ asset('books/' . $book->cover_image) }}" class="card-img-top" alt="{{ $book->title }}">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $book->title }}</h5>
                    <p class="card-text">Author: {{ $book->author }}</p>
                    <p class="card-text text-truncate">{{ $book->description }}</p>
                    <p class="card-text"><strong>Price: ₹{{ $book->price }}</strong></p>
                    <p class="card-text">Stock: {{ $book->stock }}</p>
                    <p class="card-text">Category: {{ $book->name }}</p>
                    <div class="card-actions mt-auto">
                        <a href="{{ url('editBook/' . $book->id) }}" class="btn btn-success btn-sm">Edit</a>
                        <a href="{{ url('deleteBook/' . $book->id) }}" class="btn btn-danger btn-sm">Delete</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination links -->
    <div class="d-flex justify-content-center mt-4">
        {{ $books->links('pagination::bootstrap-5') }}
    </div>
</div>

@stop
