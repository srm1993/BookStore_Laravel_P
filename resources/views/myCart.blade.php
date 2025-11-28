@extends('customerlayout.default')
@section('content')
<style>
    .container-table{
        margin-top:100px;
        margin-left:200px;
        width:80%;
        text-align:center;
        justify-content:center;
   }
</style>
<div class="container-table">
    <h2 class="text-center text-primary p-3">View All Orders</h2>
    <table class="table table-striped  table-hover ">
        <h4>{{Session::get('message')}}</h4>
        <tr>
            <th>Sl No</th>
            <th>Name</th>
            <th>Book Title</th>
            <th>Book Image</th>
            <th>Book Author</th>
            <th> Quantity</th>
            <th>Price</th>
            <th>Total Price</th>
            <th>Action</th>
        </tr>
        @php
        $totalAmount=0;
        @endphp
        @forelse ($books as $book)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $book->name}}</td>
            <td>{{ $book->title }}</td>
            <td><img src="books/{{ $book->cover_image }}" alt="cover image" height="100px" width="100px"></td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->quantity }}</td>
            <td>{{ $book->price }}</td>
            <td>{{ $book->quantity*$book->price}}</td>
            <td><a href="/removeFromCart/{{$book->book_id}} " class="btn btn-danger">delete</a></td>
        </tr>
        @php
        $totalAmount+=$book->quantity*$book->price;
        @endphp
        @empty
        <tr>
            <td colspan="10">no order found</td>
        </tr>
        @endforelse
        <tr>
            <td colspan="7">total order amount</td>
            <td>{{$totalAmount}}</td>
        </tr>
    </table>    
</div>
    @if(count($books)>0)
    <div class="btn-container " style="text-align:center;color:red">
        <form action="/makeOrder" method="post">
            @csrf
            <input type="hidden" name="total_amount" value="{{$totalAmount}}"/>
            <button class="order-btn">proceed to order</button>
        </form>


    </div>
    @endif

@endsection