@extends('layout.default')
@section('content')
    <style>
        .register-container{
        height:500px;
        width:400px;
        border:2px solid none;
        margin-top:50px;
        box-shadow:4px 4px 25px gray;
        border-radius:5px;
        display:flex;
        justify-content:center;
        margin-left:600px;

        }
        .register-container h2{
        text-align:center;
        padding-top:30px;
        text-transform:capitalize;
        font-style:italic;
        }
        .register-container input{
        border:none;
        margin-top:20px;
        width:300px;
        height:45px;
        margin-left:20px;
        border-radius:10px;
        box-shadow:2px 2px 4px gray;
        transition:0.5s;
        font-style:italic;
        padding-left:20px;
        }
        .register-container input:hover{
            transform:scale(1.03);
        }
        .register-container button{
        border:none;
        text-transform:Capitalize;
        margin-top:50px;
        width:300px;
        margin-left:20px;
        height: 45px;
        border-radius:5px;
        background:linear-gradient(to bottom,blue,lightblue);
        color:white;
        font-size:20px;
        font-style:italic;
        box-shadow:2px 2px 4px gray; 
        transition:0.6s;
        }
        .register-container button:hover{
            transform:scale(1.03);
        }

    </style>
<div class="register-container">
    <form action="/registerSubmit" method="POST">
        @csrf
        <p class="text-center text-success">{{ Session::get('message') }}</p>
        <h2 class="text-primary"> Register Here </h2>
        <input type="text" name="name" id="name" placeholder="Enter your name" ><br>
        <input type="email" name="email" id="email" placeholder="Enter your email" ><br>
        <input type="password" name="password" id="password" placeholder="Enter your password"><br>
        <button type="submit" name="btn" id="btn">Register</button>
    </form>
</div>
@endsection
