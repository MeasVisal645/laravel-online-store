@extends('layouts.app')
@section('title', $product ? 'Edit product' : 'New product')

@section('content')
@include('admin._nav')
<h1 class="h3 mb-3">{{ $product ? 'Edit product' : 'New product' }}</h1>

<form method="POST" enctype="multipart/form-data" class="card card-body shadow-sm"
      action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if ($product) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="{{ old('name', $product?->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                <option value="">Choose…</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $product?->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product?->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Price ($)</label>
            <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product?->price) }}" class="form-control @error('price') is-invalid @enderror" required>
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Stock</label>
            <input type="number" min="0" name="stock" value="{{ old('stock', $product?->stock ?? 0) }}" class="form-control @error('stock') is-invalid @enderror" required>
            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                       @checked(old('is_active', $product?->is_active ?? true))>
                <label class="form-check-label" for="is_active">Active (visible in shop)</label>
            </div>
        </div>
        <div class="col-12">
            <label class="form-label">Images (JPG, PNG or WebP, max 2 MB each, up to 5)</label>
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                   class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
            @error('images') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @foreach ($errors->get('images.*') as $messages)
                <div class="invalid-feedback d-block">{{ $messages[0] }}</div>
            @endforeach
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>

@if ($product && $product->images->isNotEmpty())
    <h2 class="h5 mt-4">Current images</h2>
    <div class="d-flex gap-3 flex-wrap">
        @foreach ($product->images as $image)
            <form id="del-img-{{ $image->id }}" method="POST" action="{{ route('admin.images.destroy', $image) }}">
                @csrf @method('DELETE')
            </form>
            <div class="card" style="width:140px">
                <img src="{{ $image->url() }}" class="card-img-top" alt="">
                <button form="del-img-{{ $image->id }}" class="btn btn-sm btn-outline-danger m-2">Remove</button>
            </div>
        @endforeach
    </div>
@endif
@endsection
