@extends('layouts.app')
@section('title', 'Chi tiết đơn hàng '.$cartId)
@section('content')
<div class="container">
    <h1>Danh sách sản phẩm trong đơn hàng #{{ $cartId }} </h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Hình ảnh</th>
                {{-- @can('role', 'full')
                <th>Hành động</th>
                @endcan --}}
            </tr>
        </thead>
        <tbody>
            @foreach($cartItems as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ number_format($item->price, 2) }} VNĐ</td>
                    <td>{{ $item->quantity }}</td>
                    <td><img src="{{ $item->product->image }}" style="width: 50px; height: auto;" alt="{{ $item->product->image }}"></td>
                    {{-- @can('role', 'full')
                    <td>
                        <!-- Nút Sửa -->
                        <a href="{{ route('cart_items.edit', ['cartId' => $cartId, 'itemId' => $item->id]) }}" class="btn btn-primary btn-sm">Sửa</a>
                        
                        <!-- Nút Xóa -->
                        <form action="{{ route('cart_items.destroy', ['cartId' => $cartId, 'itemId' => $item->id]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                        </form>
                    </td>
                    @endcan --}}
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <a href="javascript:history.back()" class="btn btn-secondary">Quay lại</a>
    {{ $cartItems->links() }}
</div>
@endsection
