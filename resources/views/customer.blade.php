@extends('customerlayout.default')
@section('content')
<style>
    .container{
        margin-top:80px;
        margin-left:50px;
    }
    .book-img {
        height: 200px;
        width: 100%;
        object-fit: cover;
    }
    .book-found{
        margin-left:50px;
        margin-top:50px;
        text-align:center;
        font-size:25px;
        background-color:red;
        color:white;
    }
</style>

<div class="container">
    <div class="row">
        <!-- Categories Sidebar -->
        <div class="col-md-4">
            <div class="list-group mt-5">
                <a href="#" class="list-group-item list-group-item-action active" aria-current="true">
                    The current link item
                </a>
                @foreach($allCategory as $category)
                    <a href="/category/{{$category->id}}" class="list-group-item list-group-item-action">
                        {{$category->name}}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Books Grid -->
        <div class="col-md-8 mt-5">
            <div class="row">
                @forelse($allBook as $book)
                    <div class="col-md-4 mb-4"> <!-- 4 per row -->
                        <div class="card">
                            <img src="/books/{{ $book->cover_image }}" class="card-img-top book-img" alt="{{ $book->title }}">
                            <div class="card-body p-2">
                                <h6 class="card-title text-center">{{ $book->title }}</h6>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 book-found">
                        <p>No books found in this category.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
