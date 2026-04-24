@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Thông Tin Thanh Toán</h2>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tên Sản Phẩm</th>
                <th>Hình Ảnh</th>
                <th>Giá</th>
                <th>Số Lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @php $tong = 0; @endphp
            @foreach ($cartItems as $item)
                @php $tong += ($item->price * $item->quantity); @endphp
                <tr>
                    <td>{{ $item->name }}</td>
                    <td><img src="{{ $item->image }}" alt="{{ $item->name }}" style="width: 100px;"></td>
                    <td>{{ number_format($item->price, 0, ',', '.') }} VNĐ</td>
                    <td>
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" class='qty' min="1" style="width: 50px;">
                            <button type="submit" class="btn btn-primary">Cập Nhật</button>
                        </form>
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Xóa</button>
                        </form>
                    </td>
                    <td>{{ number_format($item->price * $item->quantity, 0, ',', '.') }} VNĐ</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-end">Tổng tiền là:</td>
                <td colspan="1" class="text-end text-danger">{{ number_format($tong, 0, ',', '.') }} VNĐ</td>
            </tr>
        </tbody>
    </table>

    <form action="{{ route('cart.complete') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $cartId }}">

        <div class="form-group">
            <label for="address">Địa Chỉ</label>
            <input type="text" class="form-control" id="address" name="address" required>
        </div>

        <div class="form-group">
            <label for="phone">Số Điện Thoại</label>
            <input type="tel" class="form-control" id="phone" name="phone" required>
        </div>
        <a href="{{ route('cart.index') }}" >Trở về</a>
        <a href="{{ route('products.list') }}" class="btn btn-info">Tiếp tục mua hàng</a>
        <button type="submit" class="btn btn-success">Xác Nhận Đơn Hàng</button>
    </form>
</div>
@endsection
