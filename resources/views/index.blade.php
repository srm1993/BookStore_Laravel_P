@extends('layout.default')
@section('content')
<style>
    /* Center carousel and reduce size */
    #carouselExampleCaptions {
        max-width: 100%;  /* Reduce overall width */
        margin-top:0px;  /* Center carousel */
    }

    /* Adjust image size */
    #carouselExampleCaptions .carousel-inner img {
        height: 500px;   /* Reduced height */
        object-fit: cover; /* Keep aspect ratio without stretching */
        width: 100%;
        border-radius: 10px; /* Optional – makes it look nicer */
    }
    .card-container{
      margin-top:50px;
    }
    .container .card{
      height:500px;
    }
     .container .card img{
      height:200px;
      width:100%;
     }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" 
crossorigin="anonymous"></script>

<div id="carouselExampleCaptions" class="carousel slide carousel-fade">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="https://images.pexels.com/photos/159866/books-book-pages-read-literature-159866.jpeg?cs=srgb&dl=pexels-pixabay-159866.jpg&fm=jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Bookstore</h5>
        <p>"Books are a gateway to knowledge, imagination, and endless possibilities."</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="https://images.rawpixel.com/image_png_800/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDI0LTExL3Jhd3BpeGVsb2ZmaWNlMTJfcGhvdG9fZGV3X2NvbG9yX3JlYWxfc3RhY2tfb2ZfYm9va3NfaXNvbGF0ZWRfb184NmJiMWZmNC1hNTFhLTQ1YjctYmZkMS0xNmM5MGJkNWNlYTQtbTNwaXp1b3cucG5n.png" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Bookstore</h5>
        <p>Some representative placeholder content for the second slide.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="https://plus.unsplash.com/premium_photo-1669652639337-c513cc42ead6?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9va3N8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Bookstore</h5>
        <p>Some representative placeholder content for the third slide.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>


<div class="container card-container">
    <div class="row">
      <div class="col-md-3">
        <div class="card">
          <img src="https://png.pngtree.com/png-vector/20240515/ourmid/pngtree-open-book-logo-png-image_12467719.png" class="card-img-top" >
          <div class="card-body">
            <h3 class="card-title">php</h3>
            <p class="card-text">"**Mastering PHP**" is a comprehensive guide to learning dynamic web development using PHP with practical, real-world examples.
</p>
            <a href="#" class="btn btn-primary">Go somewhere</a>
          </div>
        </div>
      </div> 
      <div class="col-md-3">
        <div class="card">
          <img src="https://media.istockphoto.com/id/495477978/photo/open-book.jpg?s=612x612&w=0&k=20&c=vwJ6__M7CVPdjkQFUv9j2pr7QJiQ9bWW_5jXjR9TcjY=" class="card-img-top" >
          <div class="card-body">
            <h3 class="card-title">Java</h3>
            <p class="card-text">"**Mastering Java**" is a complete guide that helps readers learn Java from basics to advanced concepts with practical examples.
</p>
            <a href="#" class="btn btn-primary">Go somewhere</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRDp3cCfw7WNcym3uuyKIfD69GX861u5BfgOw&s" class="card-img-top"/>
          <div class="card-body">
            <h3 class="card-title">Python</h3>
            <p class="card-text">"**Mastering Python**" is a complete guide to learning Python programming, from basics to advanced concepts, with hands-on examples and projects.
</p>
            <a href="#" class="btn btn-primary">Go somewhere</a>
          </div>
        </div>
      </div><div class="col-md-3">
        <div class="card">
          <img src="https://images.rawpixel.com/image_png_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvam9iNjgyLTI0NS1wLnBuZw.png" class="card-img-top"/>
          <div class="card-body">
            <h3 class="card-title">Mern</h3>
            <p class="card-text">"**Mastering MERN**" is a complete guide to building full-stack web applications using MongoDB, Express, React, and Node.js.
</p>
            <a href="#" class="btn btn-primary">Go somewhere</a>
          </div>
        </div>

    </div>
</div>
@endsection
