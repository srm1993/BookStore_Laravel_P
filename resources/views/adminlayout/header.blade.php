<style>
    .navbar{
      height:70px;
      background: linear-gradient(to bottom, #0000ff, #0077ff, #00ccff);  
      margin-top:0px;   
    }
    .navbar .navbar-brand{
      color:white;
      margin-left:40px;
      font-size:30px;
      font-style:italic;
    }
    .navbar li a {
      color:white;
      padding-right:100px;
      font-size:20px;
      font-style:italic;
      text-transform:Capitalize;
      text-decoration:none;
      word-spacing:40px;
    }
    .navbar .nav-button{
      border:2px solid none;
      margin-left:30px;
      width:110px;
      text-align:center;
      box-shadow:4px 4px 10px white;
      transition:0.9s;


    }
    .navbar .nav-button:hover{
      transform:scale(1.1);

    }

</style>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">AdminDashboard</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto p-5">
        <li class="nav-item">
          <a class="nav-link active text-white" aria-current="page" href="/admin">Home</a>
        </li>
         <li class="nav-item ">
          <a class="nav-link " aria-current="page" href="/insertBook">InsertBook</a>
        </li>
         <li class="nav-item ">
          <a class="nav-link" aria-current="page" href="/addCategory">AddCategory</a>
        </li>
        <li class="nav-item ">
          <a class="nav-link" aria-current="page" href="/displayBook">DisplayBook</a>
        </li>
         <li class="nav-item ">
          <a class="nav-link" aria-current="page" href="/fetchOrder">ViewAllOrder</a>
        </li>
        <li class="nav-item ">
          <button class="btn btn-warning nav-button "><a href="/logout" class="text-center">Logout</a></button>
        </li>
      </ul>
    </div>
  </div>
</nav>


