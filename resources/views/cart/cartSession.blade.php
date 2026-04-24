@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Thông tin giỏ hàng của bạn</h2>


    @if (count($cart) > 0)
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
                @php
                $tong=0;
            @endphp
                @foreach ($cart as $id => $item)
                @php
                      $tong +=( $item['price'] * $item['quantity']);
                  @endphp
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td><img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" style="width: 100px;"></td>
                    <td>{{ number_format($item['price'], 0, ',', '.') }} VNĐ</td>
                    <td>
                        <form action="{{ route('cart.update', $id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" class='qty' min="1" style="width: 50px;">
                            <button type="submit" class="btn btn-primary">Cập Nhật</button>
                        </form>
                        <form action="{{ route('cart.remove', $id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Xóa</button>
                        </form>
                    </td>
                    <td>{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} VNĐ</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="4" class="text-end ">Tổng tiền là: </td>
                    <td colspan="1" class="text-end text-danger">{{ $tong }} VND</td>
                </tr>
            </tbody>
        </table>

        <div class="text-end">
            <a href="{{ route('products.list') }}" >Tiếp tục mua hàng</a>
        </div>
    @else
        <p>Giỏ hàng của bạn đang trống.</p>
    @endif
</div>
<script>
    $('body').on('change','.qty',function(e){
        e.preventDefault();
        let quantity=$(this).val();
        if(quantity==='0'){
            $(this).val(1)
        }
    })
</script>
@endsection
