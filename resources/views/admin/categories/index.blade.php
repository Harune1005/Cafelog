@extends('layouts.app')

@section('title', 'Admin: Categories')

@section('content')
<div class="container">
    <form action="{{ route('admin.categories.store') }}" method="post">
        @csrf
        <div class="row">
            <div class="col mb-3 ">
                <input type="text" name="name"  class="form-control" placeholder="Add a category" value="{{ old('name')}}">
            </div>
            <div class="col mb-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>Add
                </button>
            </div>
            @error('name')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

        </div>
    </form>

    <table class="table table-hover align-middle border text-secondary">
     <thead class="small fw-bold bg-primary">


            <tr>
                <th>#</th>
                <th>NAME</th>
                <th>COUNT</th>
                <th>LAST UPDATE</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($all_categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->categoryPost()->count() }}</td>
                <td>{{ $category->updated_at}}</td>
                <td>
                    <div class="d-flex gap-2 p-0">
                            <button class=" btn border border-warning bg-white text-warning mx-auto"data-bs-toggle="modal" data-bs-target="#edit-category-{{ $category->id }}" >
                                <i class="fa-solid fa-pen text-warning"></i>
                            </button>
                       
                        @include('admin.categories.modal.edit')
                      
                            <button class="btn border border-danger bg-white text-danger mx-auto" data-bs-toggle="modal" data-bs-target="#delete-category-{{ $category->id }}">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                         @include('admin.categories.modal.delete') 
                    </div>
                </td>
            </tr>
            @endforeach
            @if ( $uncategorised_count > 0)
            <tr>
                <td></td>
                <td>
                    Uncategorised
                </td>
                <td>
                    {{ $uncategorised_count }}
                </td>
                <td></td>
                <td></td>
            </tr>
            
           @endif
        </tbody>
</table>
</div>

<style>
.table > thead.bg-pink {
    background-color: #d9b7b7 !important; /* ピンク */
    color: black !important; /* 文字色 */
}
</style>

@endsection