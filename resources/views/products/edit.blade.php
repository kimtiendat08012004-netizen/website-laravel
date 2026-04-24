<!-- resources/views/products/edit.blade.php -->
@extends('main-page.app')

@section('content')
<div class="container">
    <h2 class="my-4">Chỉnh sửa sản phẩm</h2>
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="name">Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" id="name" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="form-group mb-3">
            <label for="description">Mô tả</label>
            <textarea name="description" class="form-control" id="description">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="form-group mb-3">
            <label for="quantity">Số lượng</label>
            <input type="number" name="quantity" class="form-control" id="quantity" value="{{ old('quantity', $product->quantity) }}" required>
        </div>
        <div class="form-group mb-3">
            <label for="price">Giá</label>
            <input type="number" name="price" class="form-control" id="price" value="{{ old('price', $product->price) }}" required>
        </div>
        <div class="form-group mb-3">
            <label for="image">Ảnh sản phẩm</label>
            @if ($product->image)
                <div class="mb-2">
                    <img src="{{ asset($product->image) }}" alt="Product Image" width="100">
                </div>
            @endif
            <input type="file" name="image" class="form-control" id="image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-success">Cập nhật sản phẩm</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
