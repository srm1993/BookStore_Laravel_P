@extends('layout.default')
@section('content')

<style>
    .container{
        height:400px;
        width:400px;
        border:2px solid none;
        margin-top:50px;
        box-shadow:4px 4px 25px gray;
        border-radius:5px;
        margin-bottom:150px;
    }
    .container h2{
        text-align:center;
        padding-top:30px;
        text-transform:capitalize;
        font-style:italic;
    }
    .container input{
        border:none;
        margin-top:20px;
        width:300px;
        height:45px;
        margin-left:40px;
        border-radius:10px;
        box-shadow:2px 2px 4px gray;
        transition:0.5s;
        font-style:italic;
    }
    .container input:hover{
    transform:scale(1.02);



    }
    .container button{
        border:none;
        text-transform:Capitalize;
        margin-top:50px;
        width:300px;
        margin-left:40px;
        height: 45px;
        border-radius:5px;
        background:linear-gradient(to bottom,blue,lightblue);
        color:white;
        font-size:20px;
        font-style:italic;
        box-shadow:2px 2px 4px gray; 
        transition:0.6s;
    }
    .container button:hover{
        transform:scale(1.02);
        color:black;

    }
    .container a{
        margin-left:10px;
        text-decoration:none;
    }

</style>
<div class="container">
    <div class="row">
    <form action="/loginSubmit" method="POST">
    @csrf
    <h2 class="text-primary">login here</h2>
    <p class="text-center text-success">{{ Session::get('message') }}</p>
    <input type="email" name="email" id="email" class="input-feild" placeholder="Enter your Email"/>
    <input type="password" name="password" id="password" class="input-feild" placeholder="Enter your password"/>
    <button class="" type="submit" name="btn" id="btn">Login</button>
    <a class=" text-success fs-5 p-2 m-2" href="#">forgot password?</a>
    </form>
</div>
</div>

@stop
