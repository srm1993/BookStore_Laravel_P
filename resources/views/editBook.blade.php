@extends('adminlayout.default')
<style>
        .container{
            margin-top:100px;
        }
</style>
@section('content')
<div class="container ">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Book Details</h4>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Book Title</label>
                    <input type="text" class="form-control" name="title" id="title" 
                           value="{{ $book->title }}" placeholder="Enter Book Title" required>
                </div>

                <div class="mb-3">
                    <label for="author" class="form-label">Author Name</label>
                    <input type="text" class="form-control" name="author" id="author" 
                           value="{{ $book->author }}" placeholder="Enter Author Name" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Book Description</label>
                    <textarea class="form-control" name="description" id="description" rows="3" 
                              placeholder="Enter Book Description" required>{{ $book->description }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" class="form-control" name="price" id="price" 
                               value="{{ $book->price }}" placeholder="Enter Book Price" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="stock" class="form-label">Quantity in Stock</label>
                        <input type="number" class="form-control" name="stock" id="stock" 
                               value="{{ $book->stock }}" placeholder="Enter Quantity" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="cover_image" class="form-label">Book Cover Image</label>
                    <input type="file" class="form-control" name="cover_image" id="cover_image">
                    @if ($book->cover_image)
                        <div class="mt-2">
                            <img src="{{ asset('books/'.$book->cover_image) }}" 
                                 alt="Book Cover" class="img-thumbnail" width="120">
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">Category</label>
                    <select class="form-select" name="category_id" id="category_id" required>
                        <option hidden>Choose Book Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" 
                                @if($book->category_id === $category->id) selected @endif>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save me-1"></i> Update Book
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
