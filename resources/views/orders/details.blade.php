@extends('layouts.app')
@section('title', 'Chi Tiết Đơn Hàng #'.$order->id)
@section('content')
    <div class="container">
        <h1 class="text-center">Chi Tiết Đơn Hàng #{{ $order->id }}</h1>
        <p><strong>Trạng Thái:</strong> {{ $order->status }}</p>
        <p><strong>Ngày Tạo:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>

        <h2>Danh Sách Sản Phẩm</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Tên Sản Phẩm</th>
                    <th>Giá</th>
                    <th>Số Lượng</th>
                    <th>Hình ảnh</th>
                    <th>Tổng Giá</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ number_format($item->price, 0, ',', '.') }} VNĐ</td>
                        <td>{{ $item->quantity }}</td>
                        <td><img src="{{ $item->product->image }}" style="width: 50px; height: auto;" alt="{{ $item->product->image }}"></td>
                        <td>{{ number_format($item->price * $item->quantity, 0, ',', '.') }} VNĐ</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h4>Tổng Tiền: {{ number_format($order->items->sum('price'), 0, ',', '.') }} VNĐ</h4>

        <a href="{{ route('orders.info',Auth::user()->name) }}" class="btn btn-primary">Quay Lại Danh Sách Đơn Hàng</a>
    </div>
@endsection
