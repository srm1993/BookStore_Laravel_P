<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Category;

class BookController extends Controller
{
    public function storeBook(Request $request){
        // dd($request->all());
        if($request->hasFile('cover_image'))
        $imageName=time().'.'.$request->cover_image->extension();
        $destinationPath = public_path('books');
        $request->cover_image->move($destinationPath,$imageName);
        $book=new Book();
        $book->title=$request->title;
        $book->author=$request->author;
        $book->description=$request->description;
        $book->price=$request->price;
        $book->stock=$request->stock;
        $book->cover_image=$imageName;
        $book->category_id=$request->category_id;
        $book->save();
        if($book)
            return redirect('/insertBook')->with('message','Book Added');
        else
            return redirect('/insertBook')->with('message','Something Went Wrong');
    }
    function deleteBook($id){

        $book=Book::find($id);
        File::delete(public_path('/books'.$book->cover_image));
        $book->delete();
        return redirect('/displayBook')->with('message','book deleted successfully');
    }
    function editBook($id){
        $book=Book::find($id);
        $categories=Category::all();
        return view('editBook',compact('book','categories'));
    }
     function updateBook(Request $request,$id){
        $book=Book::find($id);
        if($request->hasFile('cover_image')){
            $imageName=time().'.'.$request->cover_image->extension();
            $destinationPath=public_path('books');
            $request->cover_image->move($destinationPath,$imageName);
            File::delete(public_path('books/'.$book->cover_image));
            $book->cover_image=$imageName;
        }
        $book->title=$request->title;
        $book->author=$request->author;
        $book->description=$request->description;
        $book->price=$request->price;
        $book->stock=$request->stock;
        $book->category_id=$request->category_id;
        $book->save();
        return redirect('displayBook')->with('message',"book updated");

        
     }
     function viewBook(){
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
        return view('viewBook')->with('books',$books);
     }
    
}
