@extends('customerlayout.default')
@section('content')
<style>
    .container-table {
        margin-top: 100px;
        margin-left: 200px;
        width: 80%;
        text-align: center;
        justify-content: center;
    }

    .cancelled-row {
        text-decoration: line-through;
    }
   .table th, 
.table td {
    text-align: center;
    vertical-align: middle;
}


</style>

<div class="container-table">
    <h2 class="text-center text-primary p-3">View Orders</h2>

    <h4>{{ Session::get('message') }}</h4>

    <table class="table table-striped table-hover">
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
            <th>Action</th>
        </tr>

        @php
            $previousOrderId = null;
        @endphp


        
        @foreach ($orders as $order)
            @php
                // Count how many rows have the same order ID
                $rowCount = $orders->where('order_id', $order->order_id)->count();
            @endphp

            <tr @if($order->status == 'cancelled')  @endif>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $order->name }}</td>

                {{-- Show Order ID only once per group --}}
                @if ($order->order_id != $previousOrderId)
                    <td rowspan="{{ $rowCount }}">{{ $order->order_id }}</td>
                @endif

                <td>{{ $order->title }}</td>
                <td>
                    <img src="books/{{ $order->cover_image }}" alt="cover image" height="100px" width="100px">
                </td>
                <td>{{ $order->author }}</td>
                <td>{{ $order->quantity }}</td>
                <td>{{ $order->price }}</td>

                {{-- Show Total Amount, Status, and Action only once per order_id --}}
                @if ($order->order_id != $previousOrderId)
                    <td rowspan="{{ $rowCount }}">{{ $order->total_amount }}</td>

                    <td rowspan="{{ $rowCount }}">
                        @if($order->status == 'cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @elseif($order->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($order->status == 'delivered')
                            <span class="badge bg-success">Delivered</span>
                        @else 
                            <span class="badge bg-secondary">{{ $order->status }}</span>
                        @endif
                    </td>

                    <td rowspan="{{ $rowCount }}">
                        @if($order->status == 'pending')
                            <a href="/cancelOrder/{{ $order->order_id }}" class="btn btn-sm btn-outline-danger">Cancel</a>
                        @elseif(strtolower(trim($order->status)) == 'cancelled')
                            <span class="fs-3 text-danger cancelled-row"  >Cancelled</span>
                        @else
                            <span>Not available</span>
                        @endif
                    </td>
                @endif
            </tr>

            @php
                $previousOrderId = $order->order_id;
            @endphp
        @endforeach
    </table>
</div>
@endsection
