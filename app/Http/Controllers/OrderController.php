<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Orderitem;
use App\Models\Book;
use App\Models\Cart;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{   
    
    function order($id){
     $book=Book::find($id);
    return view('order')->with('book',$book);
    }
    public function orderNow(Request $request,$id)
    {
    $user_id = Session::get('user_id');
   $price = $request->price;
    $quantity = $request->quantity;
    $total_amount = $price * $quantity;
    // Create order
    $order = new Order();
    $order->user_id = $user_id;
    $order->total_amount = $total_amount;
    $order->save();
    // Get the newly created order ID
    $lastInsertedId = $order->id;
    // Update book stock
    $book = Book::find($id);
    $newQuantity = $book->stock - $quantity;
    $book->stock = $newQuantity;
    $book->save();
    // Create order item
    $orderItem = new OrderItem();
    $orderItem->order_id = $lastInsertedId;
    $orderItem->book_id = $id;
    $orderItem->quantity = $quantity;
    $orderItem->price = $price;
    $orderItem->save();
    if ($orderItem) {
        return redirect('/viewBook')->with('message', 'Order placed successfully');
    } else {
        return redirect('/viewBook')->with('message', 'Something went wrong');
    }

     }
     public function fetchOrder(){
        $orders=OrderItem::join('orders','order_items.order_id','=','orders.id')->join('users','orders.user_id','=','users.id')->join(
            'books','order_items.book_id','=','books.id')->select(
                'users.id as user_id',
                'users.name',
                'orders.id as order_id',
                'order_items.quantity',
                'order_items.price',
                'books.id as book_id',
                'books.cover_image',
                'books.title',
                'books.author',
                'orders.total_amount',
                'orders.status'
            )->get();
            return view('viewOrder')->with('orders',$orders);
            
     }
     public function updateStatus(Request $request,$id){
        $order=Order::find($id);
        $order->status=$request->status;
        $order->save();
        return redirect('/fetchOrder')->with('message','status updated');

     }
     public function myOrder(){
        $userid=Session::get('user_id');
        $orders=OrderItem::join('orders','order_items.order_id','=','orders.id')->join('users','orders.user_id','=','users.id')->join(
            'books','order_items.book_id','=','books.id')->where('users.id',$userid)->select(
                'users.id as user_id',
                'users.name',
                'orders.id as order_id',
                'order_items.quantity',
                'order_items.price',
                'books.id as book_id',
                'books.cover_image',
                'books.title',
                'books.author',
                'orders.total_amount',
                'orders.status'
            )->get();
            return view('myOrder')->with('orders',$orders);
     }
     public function addToCart($id){
        $user_id=Session::get('user_id');
        $cartItem=Cart::where('book_id',$id)->first();
        if($cartItem){
            $cart=Cart::where('book_id',$id)->update(['quantity'=>$cartItem->quantity+1]);

        }else{
            $cart=Cart::insert(['user_id'=>$user_id,'book_id'=>$id]);
        }if($cart){
            return redirect('/viewBook')->with('message','book added to cart');
        }else{
             return redirect('/viewBook')->with('message','book not added to cart');

        }
     }
     public function myCart(){
        $user_id=Session::get('user_id');
        $books=Cart::join('books','carts.book_id','=','books.id')->join('users','carts.user_id','=','users.id')->where('users.id',$user_id)->get();
        return view('myCart')->with('books',$books);
     }
     public function makeOrder(Request $request){
        $user_id=Session::get('user_id');
        $total_amount=$request->total_amount;
        $order=new Order();
        $order->user_id=$user_id;
        $order->total_amount=$total_amount;
        $order->save();
        $lastInsertedId=$order->id;
        $allOrders=Cart::join('books','carts.book_id','=','books.id')->where('user_id',$user_id)->get();
        for($i=0;$i<count($allOrders);$i++){
            OrderItem::insert([
                'order_id'=>$lastInsertedId,
                'book_id'=>$allOrders[$i]->book_id,
                'quantity'=>$allOrders[$i]->quantity,
                'price'=>$allOrders[$i]->price
            ]);
            $books=Book::find($allOrders[$i]->book_id);
            $newQuantity=$books->stock-$allOrders[$i]->quantity;
            $books->stock=$newQuantity;
            $books->save();
        }
        Cart::where('user_id',$user_id)->delete();
        if($order){
            return redirect('/myCart')->with('message','order placed successfully');
        }else{
            return redirect('/myCart')->with('message','something went wrong');
        }

     }
     public function cancelOrder($id)
{
    $order = Order::find($id);
    $order->status = 'cancelled';
    $order->save();
    $orderItems = OrderItem::where('order_id', $id)->get();
    foreach ($orderItems as $item) {
        $book = Book::find($item->book_id);
        if ($book) {
            $book->stock += $item->quantity;
            $book->save();
        }
    }
    return redirect('myOrder')->with('success', 'Order cancelled successfully');
}
public function removeFromCart($id){
    $user_id= Session::get('user_id');
    $cart=Cart::where('book_id',$id)->where('user_id',$user_id);
    $cart->delete();
    return redirect('/myCart')->with('message','remove from cart successfully');
}
public function generatePDF(){
    $orders=OrderItem::join('orders','order_items.order_id','=','orders.id')->join('users','orders.user_id','=','users.id')->join(
            'books','order_items.book_id','=','books.id')->select(
                'users.id as user_id',
                'users.name',
                'orders.id as order_id',
                'order_items.quantity',
                'order_items.price',
                'books.id as book_id',
                'books.cover_image',
                'books.title',
                'books.author',
                'orders.total_amount',
                'orders.status'
            )->get();
            $data=[
                'orders'=>$orders
            ];
            $pdf=PDF::loadView('allOrderPdf',$data);
            return $pdf->download('AllOrders.pdf');
}
}
