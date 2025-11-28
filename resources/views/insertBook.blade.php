@extends('adminlayout.default')
@section('content')
<style>
    .container{
        margin-top:150px;
        display:flex;
        justify-content:center;
        border: none;
        width:700px;
        border-radius:5px;
        box-shadow:2px 2px 12px gray;    
        padding-bottom:50px;
    }
    .container h2{
        text-align:center;
        padding-top:10px;
        font-style:italic;
        text-transform:capitalize;
        color:blue;
    }
    .container input{
        border:none;
        margin-top:20px;
        width:500px;
        height:45px;
        margin-left:80px;
        border-radius:5px;
        box-shadow:2px 2px 4px gray;
        transition:0.5s;
        font-style:italic;
        padding-left:20px;
    }
    .container input:focus{
        border-top:none;
    }
    .container button{
        border:none;
        text-transform:Capitalize;
        margin-top:50px;
        width:500px;
        margin-left:80px;
        font-size:20px;
        height: 45px;
        border-radius:5px;
        background:linear-gradient(to bottom,blue,lightblue);
        color:white;
        text-align:center;
        font-size:20px;
        font-style:italic;
        box-shadow:2px 2px 4px gray; 
        transition:0.6s;
        padding-bottom:20px;
        z-index: 999;

    }
    .container select{
        margin-left:80px;
        margin-top:20px;
        padding-top:15px;
        text-align:center;
    }
</style>

<div class="container">
    <div class="row">
    <h2 >Add Book</h2>
    <form action="/storeBook" method="post" enctype="multipart/form-data">
        @csrf
        <input type="text" name="title" id="title" placeholder="Enter Book Title"><br>
        <input type="text" name="author" id="author" placeholder="Enter Author Name"><br>
        <input type="text" name="description" id="description" placeholder="Enter Book Description"><br>
        <input type="text" name="price" id="price" placeholder="Enter Book Price"><br>
        <input type="text" name="stock" id="stock" placeholder="Enter Quantity"><br>
        <input type="file" name="cover_image" id="cover_image" placeholder="Enter Book Image"><br>
        <select name="category_id" id="category_id">
            <option hidden>Choose Book Category</option>
            @foreach ($categories as $category )
                <option value="{{$category->id}}">{{$category->name}}</option>
            @endforeach
        </select><br>
        <button type="submit" id="btn" name="btn">insert</buttom>
    </form>
</div>
</div>
@endsection
