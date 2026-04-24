<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CartControl extends Controller
{
    // Hiển thị danh sách giỏ hàng
    public function index(Request $request)
    {
        $query = Cart::query();

        // Kiểm tra trạng thái lọc giỏ hàng
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        elseif($request->filled('status') && $request->status === 'all') {
            // Nếu trạng thái là 'all', không lọc theo trạng thái
        } else {
            // Mặc định lọc giỏ hàng đã xác nhận
            $query->where('status', 'confirmed');
        }

        // Kiểm tra và lọc theo ngày tạo
        if ($request->filled('date')) {
            $date = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date);
            $query->whereDate('created_at', $date);
        }

        // Kiểm tra và lọc theo tên khách hàng
        if ($request->filled('customer_name')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->customer_name . '%');
            });
        }

        // Kiểm tra và lọc theo tên sản phẩm
        if ($request->filled('product_name')) {
            $query->whereHas('items.product', function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->product_name . '%');
            });
        }

        // Lấy danh sách giỏ hàng với thông tin người dùng và sản phẩm
        $carts = $query->with('user', 'items.product')->paginate(6);

        // Trả về view hiển thị danh sách giỏ hàng
        return view('carts.index', compact('carts', 'request'));
    }

    // Hiển thị form tạo giỏ hàng mới
    public function create()
    {
        // Lấy danh sách người dùng
        $users = User::all(); // hoặc sử dụng paginate() nếu cần nhiều dữ liệu hơn

        // Trả về view tạo giỏ hàng mới
        return view('carts.create', compact('users'));
    }

    // Xử lý lưu giỏ hàng mới
    public function store(Request $request)
    {
        // Xác thực dữ liệu đầu vào
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id', // Người dùng phải tồn tại
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,approved,paid,cancelled,completed', // Trạng thái phải hợp lệ
        ]);

        // Tạo giỏ hàng mới
        Cart::create([
            'user_id' => $request->user_id,
            'address' => $request->address,
            'phone' => $request->phone,
            'status' => $request->status,
        ]);

        // Hiển thị thông báo thành công
        flash('Tạo giỏ hàng mới thành công');
        return redirect()->route('carts.index'); // Chuyển hướng về danh sách giỏ hàng
    }

    // Hiển thị chi tiết giỏ hàng
    public function show($id)
    {
        $cart = Cart::with('items')->findOrFail($id); // Lấy giỏ hàng theo ID hoặc báo lỗi nếu không tìm thấy
        return view('carts.show', compact('cart')); // Trả về view hiển thị chi tiết giỏ hàng
    }

    // Hiển thị form chỉnh sửa giỏ hàng
    public function edit($id)
    {
        $cart = Cart::findOrFail($id); // Lấy giỏ hàng theo ID hoặc báo lỗi nếu không tìm thấy
        return view('carts.edit', compact('cart')); // Trả về view chỉnh sửa giỏ hàng
    }

    // Xử lý cập nhật thông tin giỏ hàng
    public function update(Request $request, $id)
    {
        $cart = Cart::findOrFail($id); // Lấy giỏ hàng theo ID hoặc báo lỗi nếu không tìm thấy

        // Xác thực dữ liệu đầu vào
        $validated = $request->validate([
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,approved,paid,cancelled,completed', // Trạng thái phải hợp lệ
        ]);

        // Cập nhật thông tin giỏ hàng
        $cart->update([
            'address' => $request->address,
            'phone' => $request->phone,
            'status' => $request->status,
        ]);

        // Hiển thị thông báo thành công
        flash('Sửa thông tin giỏ hàng thành công');
        return redirect()->route('carts.index'); // Chuyển hướng về danh sách giỏ hàng
    }

    // Phê duyệt đơn hàng
    public function approved(Request $request, $id)
    {
        if (Auth::check()) { // Kiểm tra xem người dùng đã đăng nhập hay chưa
            $cart = Cart::find($id); // Tìm giỏ hàng theo ID

            // Kiểm tra giỏ hàng có tồn tại hay không
            if (!$cart) {
                flash('Giỏ hàng không tồn tại.'); // Hiển thị thông báo lỗi nếu không tìm thấy giỏ hàng
                return redirect()->route('carts.index'); // Chuyển hướng về danh sách giỏ hàng
            }

            // Cập nhật trạng thái giỏ hàng thành 'approved'
            $cart->update(['status' => 'approved']);

            // Hiển thị thông báo thành công
            flash('Đơn hàng đã được phê duyệt thành công.');
            return redirect()->route('carts.index'); // Chuyển hướng về danh sách giỏ hàng
        } else {
            // Nếu người dùng chưa đăng nhập
            flash('Vui lòng đăng nhập để thực hiện hành động này.'); // Hiển thị thông báo yêu cầu đăng nhập
            return redirect()->route('login'); // Chuyển hướng về trang đăng nhập
        }
    }

    // Xóa giỏ hàng
    public function destroy($id)
    {
        $cart = Cart::findOrFail($id); // Lấy giỏ hàng theo ID hoặc báo lỗi nếu không tìm thấy
        $cart->delete(); // Xóa giỏ hàng
        flash('Xóa giỏ hàng thành công.'); // Hiển thị thông báo thành công
        return redirect()->route('carts.index'); // Chuyển hướng về danh sách giỏ hàng
    }
}
