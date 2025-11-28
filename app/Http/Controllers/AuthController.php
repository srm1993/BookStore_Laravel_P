<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Mail\EmailNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
class AuthController extends Controller
{
    public function registerSubmit(Request $request){
        $data=$request->all();
        $user=User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>$data['password']
        ]);
        $mailData=[
            'name'=>$data['name'],
            'title'=>'mail from bookstore',
            'body'=>'Thankyou for register'

        ];
        Mail::to($data['email'])->send(new \App\Mail\EmailNotification($mailData));
        if($user){
            return redirect('/')->with('message','Registration Successful');
        }else{
            return redirect('/register')->with('message','Registration Failed');
        }
    }
    public function loginSubmit(Request $request){
        $credentials=$request->only('email','password');
        $user=Auth::attempt($credentials);
        $user=Auth::user();
        $user_id=$user->id;
        
        Session::put('user_id',$user_id);
        if(Auth::user()->role=='admin'){
            return redirect('/admin');
        }else{
            return redirect('/customer');
        }
    }
    public function addCategory(Request $request){
        $name=$request->name;
        $category=Category::create([
            'name'=>$name
        ]);
        if($category){
            return redirect('/addCategory')->with('message','Category Added');
        }else{
            return redirect('/addCategory')->with('message','Category Not Added');
        }
    }
    function  editCategory($id){
        $category=Category::find($id);
        return view('editCategory')->with('category',$category);
    }
    function deleteCategory($id){
        $deletecategory=Category::find($id)->delete();
        return redirect('/addCategory')->with('message','category deleted successfully');
    }
    function updateCategory(Request $request){
        $id=$request->id;
        $category=Category::find($id);
        $category->name=$request->name;
        if($category->save()){
            return redirect('/addCategory')->with('message','Category updated successfully');
        }else{
            return redirect('/addCategory')->with('message','some thing went wrong');
        }    
        }
     public function allCategory($categoryId = null)
        {
    $allCategory = Category::all();

    if ($categoryId) {
        $category = Category::findOrFail($categoryId);
         $allBook = Book::where('category_id', $categoryId)->get();
    } else {
        $category = null;
        $allBook = Book::all(); // show all books if no category
    }

    return view('customer', compact('allCategory', 'allBook', 'category'));
}
        public function logout(){
            Auth::logout();
            Session::flush();
            return redirect('/login')->with('message','user logout successfully');
}
}
