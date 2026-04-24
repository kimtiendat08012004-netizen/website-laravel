@extends('layouts.app')
@section('title', 'Thêm sản phẩm đơn hàng '.$cartId)
@section('content')
<div class="container">
    <h1>Thêm Sản Phẩm vào Giỏ Hàng</h1>
    <form action="{{ route('cart_items.store', $cartId) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="product_id" class="form-label">Sản phẩm</label>
            <select name="product_id" class="form-select" required>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">Số lượng</label>
            <input type="number" name="quantity" class="form-control" required min="1">
        </div>

        <button type="submit" class="btn btn-primary">Thêm vào Giỏ Hàng</button>
    </form>
</div>
@endsection
