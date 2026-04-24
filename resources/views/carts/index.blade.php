@extends('layouts.app')
@section('title', 'Quản trị đơn hàng')
@section('content')
<div class="container">
    <h1 class="text-center">Quản trị đơn hàng</h1>

    <form method="GET" action="{{ route('carts.index') }}" class="mb-4">
        <div class="row">
            <div class="col-md-3">
                <select name="status" class="form-control">
                    <option value="">Chọn trạng thái</option>
                    <option value="all" {{ $request->status == 'all' ? 'selected' : '' }}>Tất cả</option>
                    <option value="pending" {{ $request->status == 'pending' ? 'selected' : '' }}>Đang chờ</option>
                    <option value="confirmed" {{ $request->status == 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                    <option value="approved" {{ $request->status == 'approved' ? 'selected' : '' }}>Đã phê duyệt</option>
                    <option value="paid" {{ $request->status == 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                    <option value="cancelled" {{ $request->status == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    <option value="completed" {{ $request->status == 'completed' ? 'selected' : '' }}>Đã hoàn thành</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="date" class="form-control" value="{{ $request->date }}">
            </div>
            <div class="col-md-3">
                <input type="text" name="customer_name" placeholder="Tên khách hàng" class="form-control" value="{{ $request->customer_name }}">
            </div>
            <div class="col-md-3">
                <input type="text" name="product_name" placeholder="Tên sản phẩm" class="form-control" value="{{ $request->product_name }}">
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Tìm kiếm</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Mã đơn hàng</th>
                <th>Tên khách hàng</th>
                <th>Địa chỉ</th>
                <th>Số điện thoại</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @if ($carts->count() > 0)
            @foreach($carts as $cart)
            <tr>
                <td>{{ $cart->id }}</td>
                <td>{{ $cart->user->name }}</td>
                <td>{{ $cart->address }}</td>
                <td>{{ $cart->phone }}</td>
                <td>{{ ucfirst($cart->status) }}</td>
                <td>{{ $cart->created_at }}</td>
                <td>
                    <a href="{{ route('cart_items.index', $cart->id) }}" class="btn btn-info">Details</a>
                    @if ($cart->status === 'confirmed')
                    <form action="{{ route('carts.approved', $cart->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="submit" value="Duyệt đơn" class="btn btn-success btn-sm">
                    </form>
                    @endif
                      {{-- @can('role', 'full')
                      <a href="{{ route('carts.edit', $cart->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                      <form action="{{ route('carts.destroy', $cart->id) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <input type="submit" value="Xóa" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa không?');">
                      </form>
                @endcan --}}
                   
                </td>
            </tr>
            @endforeach
            @else
                <tr>
                    <td colspan="7" class="text-center">Không có dữ liệu</td>
                </tr>
            @endif
        </tbody>
    </table>
    <a href="{{ route('carts.index') }}" class="btn btn-info">Quay lại</a>
    {{ $carts->links() }}
</div>
@endsection
