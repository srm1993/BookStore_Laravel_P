@extends('adminlayout.default')
@section('content')


<style>
    .container{
        margin-top:150px;
        height:200px;
        width:800px;
        border:2px solid none;
        box-shadow:2px 2px 12px gray;
    }
    .container h2{
        padding-top:10px;
        margin-left:50px;
        color:blue;
        text-transform:capitalize;
     }

    .container input{
        margin-top:5px;
        margin-left:50px;
        width:400px;
        height:40px;
        text-align:center;
        border-radius:5px;
        font-size:20px;
        box-shadow:2px 2px 7px gray;
        border:none;
    }
    .container button{
        margin-left:50px;
        margin-top:20px;
        width:250px;
        height:40px;
        border:none;
        border-radius:10px;
        box-shadow:2px 2px 7px gray;
        background-color:blue;
        color:white;
        text-transform:capitalize;
        font-size:20px;
        transition:0.5s;
    }
    .container button:hover{
        transform:scale(1.05);

    }
</style>
    <div class="container">
        <h2 class=>Update</h2>
        <h3>{{Session::get('message')}}</h3>
        <form action="/updateCategory" method="POST">
        @csrf
        <input type="hidden" name="id" id="name" placeholder="Enter category name" value="{{$category->id}}">

        <input type="text" name="name" id="name" placeholder="Enter category name" value="{{$category->name}}">
        <br/>
        <button class="">Add</button>
    </form>
    </div>
    
    @endsection