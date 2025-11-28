@extends('customerlayout.default')
@section('content')

<style>
    .container-order{
        margin-top:100px;
        box-shadow:4px 4px 8px gray;
        width:800px;
        margin-left:400px;
        padding-bottom:50px;
    }
    .container-order .book-image{
        padding-bottom:50px;
        margin-top:100px;
        margin-left:-50px;

    }
    .container-order .book-details{
        margin-top:100px;
        margin-left:0px;
    }
    .container-order p{
        font-size:15px;
        text-transform:capitalize;
        font-style:italic;
    }
    .container-order span{
        font-size:16px;
        font-weight:bold;
        font-style:italic;
    }
    .container-order button{
        margin-top:40px;
        width:100%;
        height:40px;
        text-align:center;
        border-radius:5px;
        box-shadow:2px 2px 7px black;
        border:none;
        font-size:20px;
        text-transform:capitalize;
        color:white;
        background-color:red;
        transition:0.5s;
    }
    .container-order button:hover{
        transform:scale(1.05);
    }

</style>
<div style="text-align:center" class="container-order">
    <form method="post">
        @csrf
        <div class="row">
        <div class=" col-md-6 book-image">
        <img src="/books/{{ $book->cover_image }}" alt="cover image" height="250px" width="250px">
        </div>
        <div class="col-md-6 book-details">
        <p><span>Book Title:</span>{{$book->title}}</p>
        <p><span>Author:</span>{{$book->author}}</p>
        <p><span>Description:</span>{{$book->description}}</p>
        <p><span>Price:</span>{{$book->price}}</p>
        <input type="hidden" name="price" id="price" value="{{$book->price}}">
        <input type="hidden" id="quantity">
        Quantity:
        <select name="quantity" id="quantity">
            @for($i=1;$i<=$book->stock;$i++)
            <option value="{{$i}}">{{$i}}</option>   
            @endfor
        </select>   <br/>
        <button type="submit">Order</button>
        </div>
        </div>
    </form>
</div>

@endsection