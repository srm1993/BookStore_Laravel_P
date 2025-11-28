

<div class="container-table">
    <h2 class="text-center text-primary p-3">View All Orders</h2>
    <table class="table table-striped  table-hover ">
        <h4>{{Session::get('message')}}</h4>
        <tr>
            <th>Sl No</th>
            <th>Name</th>
            <th>Order Id</th>
            <th>Book Title</th>
            <th>Book Image</th>
            <th>Book Author</th>
            <th>Order Quantity</th>
            <th>Product Price</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th>UpdateStatus</th>

        </tr>
        @foreach ($orders as $order)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $order->name}}</td>
            <td>{{ $order->order_id }}</td>
            <td>{{ $order->title }}</td>
            <td><img src="books/{{ $order->cover_image }}" alt="cover image" height="100px" width="100px"></td>
            <td>{{ $order->author }}</td>
            <td>{{ $order->quantity }}</td>
            <td>{{ $order->price }}</td>
            <td>{{ $order->total_amount}}</td>
            <td>{{ $order->status }}</td>
        </tr>
        @endforeach
    </table>
</div>

