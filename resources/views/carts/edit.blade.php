@extends('layouts.app')
@section('title', 'Sửa thông tin đơn hàng '.$cart->id)
@section('content')
<div class="container">
    <h1>Sửa Giỏ Hàng</h1>
    <form action="{{ route('admin.update', $cart->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="address" class="form-label">Địa chỉ</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $cart->address) }}">
            @error('address')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Điện thoại</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $cart->phone) }}">
            @error('phone')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="pending" {{old('status', $cart->status) == 'pending' ? 'selected' : '' }}>Đang chờ</option>
                <option value="confirmed" {{old('status', $cart->status) == 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                <option value="approved" {{old('status', $cart->status) == 'approved' ? 'selected' : '' }}>Đã phê duyệt</option>
                <option value="paid" {{old('status', $cart->status) == 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                <option value="cancelled" {{old('status', $cart->status) == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                <option value="completed" {{old('status', $cart->status) == 'completed' ? 'selected' : '' }}>Đã hoàn thành</option>
            </select>
            @error('status')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <a href="{{ route('carts.index') }}" class="btn btn-info">Quay lại</a>
        <button type="submit" class="btn btn-primary">Cập nhật Giỏ Hàng</button>
    </form>
</div>

@endsection
