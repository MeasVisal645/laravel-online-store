@extends('layouts.app')
@section('title', 'Admin · Categories')

@section('content')
@include('admin._nav')
<h1 class="h3 mb-3">Categories</h1>

<form method="POST" action="{{ route('admin.categories.store') }}" class="row g-2 mb-4">
    @csrf
    <div class="col-sm-6 col-md-4">
        <input type="text" name="name" value="{{ old('name') }}" placeholder="New category name"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-auto"><button class="btn btn-primary">Add</button></div>
</form>

<div class="table-responsive">
    <table class="table bg-white shadow-sm align-middle">
        <thead><tr><th>Name</th><th>Products</th><th></th></tr></thead>
        <tbody>
        @foreach ($categories as $category)
            <tr>
                <td>
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="d-flex gap-2">
                        @csrf @method('PUT')
                        <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" required>
                        <button class="btn btn-sm btn-outline-secondary">Rename</button>
                    </form>
                </td>
                <td>{{ $category->products_count }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                          onsubmit="return confirm('Delete this category?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
