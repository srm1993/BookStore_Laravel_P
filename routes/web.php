<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\Category;
use App\Models\Book;
use App\Http\Controllers\BookController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\CheckAuth;
use App\Http\Middleware\AdminRole;
use App\Http\Middleware\CustomerRole;
use App\Http\Middleware\Revalidate;



Route::get('/', function () {
    return view('index');
});
Route::get('/login', function () {
    return view('login');
});
Route::get('/register', function () {
    return view('register');
});


Route::middleware([CheckAuth::class,Revalidate::class])->group(function(){
    Route::get('/insertBook', function () {
    $categories=Category::all();
    return view('insertBook')->with('categories',$categories);
})->middleware(AdminRole::class);
Route::post('/storeBook',[BookController::class,'storeBook'])->middleware(AdminRole::class);
Route::get('/displayBook',function(){
    $books=Book::join('categories','categories.id','=','books.category_id')
    ->select(
        'books.id',
        'books.title',
        'books.author',
        'books.description',
        'books.price',
        'books.stock',
        'books.cover_image',
        'categories.name',
        'categories.id as category_id'
    )->paginate(4);
    return view('displayBook')->with('books',$books);
})->middleware(AdminRole::class);


Route::get('/addCategory', function () {
    $categories=Category::all();
    return view('addCategory')->with('categories',$categories);
})->middleware(AdminRole::class);
Route::get('/edit/{id}',[AuthController::class,'editCategory'])->middleware(AdminRole::class);
Route::get('/delete/{id}',[AuthController::class,'deleteCategory'])->middleware(AdminRole::class);
Route::post('/updateCategory',[AuthController::class,'updateCategory'])->middleware(AdminRole::class);
Route::post('/addCategory',[AuthController::class,'addCategory'])->middleware(AdminRole::class);
Route::get('/deleteBook/{id}',[BookController::class,'deleteBook'])->middleware(AdminRole::class);
Route::get('/editBook/{id}',[BookController::class,'editBook'])->middleware(AdminRole::class);
Route::post('/editBook/{id}',[BookController::class,'updateBook'])->middleware(AdminRole::class);
Route::get('/viewBook',[BookController::class,'viewBook'])->middleware(CustomerRole::class);
Route::get('/customer', [AuthController::class, 'allCategory'])->middleware(CustomerRole::class);
Route::get('/category/{id}', [AuthController::class, 'allCategory']);
Route::get('/admin', function () {
    return view('admin');
})->middleware(AdminRole::class);
Route::get('/orderBook/{id}',[OrderController::class,'order'])->middleware(CustomerRole::class);
Route::post('/orderBook/{id}',[OrderController::class,'orderNow'])->middleware(CustomerRole::class);
Route::get('/fetchOrder',[OrderController::class,'fetchOrder'])->middleware(AdminRole::class);
Route::post('/updateStatus/{id}',[OrderController::class,'updateStatus'])->middleware(AdminRole::class);
Route::get('/myOrder',[OrderController::class,'myOrder'])->middleware(CustomerRole::class);
Route::get('/addToCart/{id}',[OrderController::class,'addToCart'])->middleware(CustomerRole::class);
Route::get('/myCart',[OrderController::class,'myCart'])->middleware(CustomerRole::class);
Route::post('/makeOrder',[OrderController::class,'makeOrder'])->middleware(CustomerRole::class);
Route::get('/cancelOrder/{id}',[OrderController::class,'cancelOrder'])->middleware(CustomerRole::class);
Route::get('/removeFromCart/{id}',[OrderController::class,'removeFromCart'])->middleware(CustomerRole::class);
Route::get('/allOrderPdf',[OrderController::class,'generatePDF'])->middleware(AdminRole::class);
});
Route::post('/registerSubmit',[AuthController::class,'registerSubmit']);
Route::post('/loginSubmit',[AuthController::class,'loginSubmit']);
Route::get('/logout',[AuthController::class,'logout']);







