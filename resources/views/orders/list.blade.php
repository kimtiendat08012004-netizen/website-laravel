@extends('layouts.app')
@section('title', 'Danh sách đơn hàng đã đặt')
@section('content')
    <div class="container">
        <h1 class="text-center">Danh Sách Đơn Hàng</h1>

        @if ($orders->isEmpty())
            <div class="alert alert-warning text-center">Không có đơn hàng nào.</div>
        @else
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Mã Đơn Hàng</th>
                        <th>Trạng Thái</th>
                        <th>Ngày Tạo</th>
                        <th>Tổng Tiền</th>
                        <th>Chi Tiết</th>
                        <th>Hủy Đơn</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->status }}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                {{ number_format($order->items->sum('price'), 0, ',', '.') }} VNĐ
                            </td>
                            <td>
                                <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info btn-sm">Xem Chi Tiết</a>
                            </td>
                            <td>
                                @if ($order->status === 'confirmed')
                                    <form action="{{ route('cart.cancel', $order->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <input type="submit" value="Hủy Đơn" class="btn btn-danger btn-sm">
                                    </form>
                                @elseif ($order->status === 'cancelled')
                                    <span class="text-muted">Đơn hàng đã hủy</span>
                                @elseif ($order->status === 'approved')
                                    <span class="text-success">Đơn hàng đã được duyệt</span>
                                @elseif ($order->status === 'paid')
                                    <span class="text-primary">Đơn hàng đã được thanh toán online</span>
                                @elseif ($order->status === 'complete')
                                    <span class="text-success">Đơn hàng đã hoàn tất</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        <a href="{{ route('products.list') }}" class="btn btn-success">Quay lại</a>
    </div>
@endsection
