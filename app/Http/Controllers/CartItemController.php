<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class CartItemController extends Controller
{
    // Hiển thị danh sách các sản phẩm trong giỏ hàng theo ID giỏ hàng
    public function index($cartId)
    {
        $cartItems = CartItem::where('cart_id', $cartId)->paginate(6);
        return view('cart_items.index', compact('cartItems', 'cartId'));
    }

    // Hiển thị trang tạo mới sản phẩm cho giỏ hàng với ID giỏ hàng và danh sách sản phẩm
    public function create($cartId)
    {
        $products = Product::all();
        return view('cart_items.create', compact('cartId', 'products'));
    }

    // Thêm sản phẩm vào giỏ hàng với thông tin đầu vào từ người dùng
    public function store(Request $request, $cartId)
    {
        // Xác thực dữ liệu đầu vào với các quy tắc và thông báo lỗi tùy chỉnh
        $validator = Validator::make(
            $request->all(),
            [
                'product_id' => 'required|exists:products,id', // Yêu cầu product_id và phải tồn tại trong bảng products
                'quantity' => 'required|integer|min:1', // Yêu cầu số lượng là số nguyên và ít nhất là 1
            ],
            [
                'product_id.required' => 'Chưa chọn sản phẩm',
                'product_id.exists' => 'Sản phẩm không tồn tại',
                'quantity.required' => 'Số lượng không được bỏ trống',
                'quantity.integer' => 'Số lượng phải là số',
                'quantity.min' => 'Số lượng phải lớn hơn 0',
            ]
        );

        // Kiểm tra xem dữ liệu đầu vào có lỗi hay không
        if ($validator->fails()) {
            // Lấy tất cả các thông báo lỗi và lưu vào session flash (hiển thị từng lỗi riêng lẻ)
            session()->flash('error_messages', $validator->errors()->all());

            // Quay lại trang trước với dữ liệu cũ đã nhập
            return redirect()->back()->withInput();
        }

        // Nếu xác thực thành công, tìm sản phẩm trong bảng Product
        $product = Product::findOrFail($request->input('product_id'));

        // Tạo một CartItem mới với thông tin đã xác thực
        CartItem::create([
            'cart_id' => $cartId,
            'product_id' => $product->id,
            'price' => $product->price,
            'quantity' => $request->input('quantity'),
        ]);

        // Lưu thông báo thành công vào session flash
        session()->flash('success', 'Thêm sản phẩm vào giỏ hàng thành công');
        return redirect()->route('cart_items.index', $cartId);
    }

    // Hiển thị trang chỉnh sửa sản phẩm trong giỏ hàng
    public function edit($cartId, $itemId)
    {
        $cartItem = CartItem::findOrFail($itemId); // Tìm sản phẩm trong giỏ hàng theo ID
        $products = Product::all();
        return view('cart_items.edit', compact('cartItem', 'cartId', 'products'));
    }

    // Cập nhật thông tin sản phẩm trong giỏ hàng
    public function update(Request $request, $cartId, $itemId)
    {
        $cartItem = CartItem::findOrFail($itemId); // Tìm sản phẩm trong giỏ hàng theo ID

        // Xác thực dữ liệu đầu vào với các quy tắc và thông báo lỗi tùy chỉnh
        $validator = Validator::make(
            $request->all(),
            [
                'product_id' => 'required|exists:products,id', // Yêu cầu product_id và phải tồn tại trong bảng products
                'quantity' => 'required|integer|min:1', // Yêu cầu số lượng là số nguyên và ít nhất là 1
            ],
            [
                'product_id.required' => 'Chưa chọn sản phẩm',
                'product_id.exists' => 'Sản phẩm không tồn tại',
                'quantity.required' => 'Số lượng không được bỏ trống',
                'quantity.integer' => 'Số lượng phải là số',
                'quantity.min' => 'Số lượng phải lớn hơn 0',
            ]
        );

        // Kiểm tra nếu xác thực thất bại
        if ($validator->fails()) {
            // Lưu các thông báo lỗi vào session flash
            session()->flash('error_messages', $validator->errors()->all());

            return redirect()->back()->withInput();
        }

        // Nếu xác thực thành công, cập nhật thông tin sản phẩm trong giỏ hàng
        $cartItem->update([
            'product_id' => $request->input('product_id'),
            'quantity' => $request->input('quantity'),
        ]);

        session()->flash('success', 'Cập nhật sản phẩm trong giỏ hàng thành công');
        return redirect()->route('cart_items.index', $cartId);
    }

    // Xóa sản phẩm khỏi giỏ hàng
    public function destroy($cartId, $itemId)
    {
        $cartItem = CartItem::findOrFail($itemId); // Tìm sản phẩm trong giỏ hàng theo ID
        $cartItem->delete(); // Xóa sản phẩm

        session()->flash('success', 'Xóa sản phẩm khỏi giỏ hàng thành công');
        return redirect()->route('cart_items.index', $cartId);
    }
}
