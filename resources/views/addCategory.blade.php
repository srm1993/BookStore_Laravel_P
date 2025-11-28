@extends('adminlayout.default')

@section('content')
<style>
    .container{
        margin-top:150px;
    }
    .table button{
        color:red;
        text-decoration:none;
    }
</style>
<div class="container">
    {{-- Flash Message --}}
    @if(Session::has('message'))
        <div class="alert alert-success text-center">
            {{ Session::get('message') }}
        </div>
    @endif

    {{-- Add Category Form --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Add New Category</h5>
        </div>
        <div class="card-body">
            <form action="/addCategory" method="POST" class="row g-3">
                @csrf
                <div class="col-md-8">
                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter category name">
                </div>
                <div class="col-md-4 d-grid">
                    <button type="submit" class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Category List --}}
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Category List</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0 text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Sl No</th>
                        <th scope="col">Category Name</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                               <a href="edit/{{ $category->id }}" 
                                class="btn btn-success btn-sm me-2 d-inline-flex align-items-center">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>

                           <a href="delete/{{ $category->id }}" 
                            class="btn btn-danger btn-sm d-inline-flex align-items-center"
                             onclick="return confirm('Are you sure you want to delete this category?')">
                              <i class="bi bi-trash me-1"></i> Delete
                            </a>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-muted py-3">No Category Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
