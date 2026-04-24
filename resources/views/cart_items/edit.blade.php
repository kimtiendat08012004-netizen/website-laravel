@extends('layouts.app')
@section('title', 'Sửa chi tiết đơn hàng 15'.$cartId)
@section('content')
<div class="container">
    <h1>Sửa Sản Phẩm trong Giỏ Hàng</h1>
    <form action="{{ route('cart_items.update', [$cartId, $cartItem->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="product_id" class="form-label">Sản phẩm</label>
            <select name="product_id" class="form-select" required>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ $cartItem->product_id == $product->id ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Giá</label>
            <input type="text" name="price" class="form-control" value="{{ $cartItem->price }}" required>
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">Số lượng</label>
            <input type="number" name="quantity" class="form-control" value="{{ $cartItem->quantity }}" required min="1">
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
</div>
@endsection
