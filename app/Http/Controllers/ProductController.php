<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Flasher\Laravel\Facade\Flasher; // Sử dụng Flasher để hiển thị thông báo
use Illuminate\Support\Facades\Storage; // Thư viện cho thao tác với file
use Illuminate\Validation\ValidationException; // Thư viện cho xử lý lỗi xác thực
use Illuminate\Support\Facades\Session; // Thư viện cho thao tác với session
use App\Models\Product; // Mô hình sản phẩm

class ProductController extends Controller
{
    // Hiển thị danh sách sản phẩm
    public function index()
    {
        $products = Product::paginate(10); // Phân trang sản phẩm
        return view('products.index', compact('products')); // Trả về view với danh sách sản phẩm
    }

    // Hiển thị trang tạo sản phẩm mới
    public function create()
    {
        return view('products.create'); // Trả về view để tạo sản phẩm
    }

    // Xử lý yêu cầu tạo sản phẩm mới
    public function store(Request $request)
    {
        try {
            // Xác thực dữ liệu đầu vào
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'quantity' => 'required|integer',
                'price' => 'required|numeric',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ], [
                // Thông báo lỗi cho từng trường
                'name.required' => 'Tên sản phẩm không được bỏ trống',
                'quantity.required' => 'Số lượng không được bỏ trống',
                'price.required' => 'Giá không được bỏ trống',
                'image.image' => 'Ảnh không hợp lệ. Chỉ cho phép định dạng jpeg, png, jpg',
            ]);

            // Kiểm tra xem có file ảnh không
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . "_" . $image->getClientOriginalName(); // Tạo tên file duy nhất
                $imagePath = $image->move(public_path('images/sanpham'), $filename); // Di chuyển file ảnh vào thư mục
                $data['image'] = 'images/sanpham/' . $filename; // Lưu đường dẫn ảnh vào dữ liệu
            }

            Product::create($data); // Tạo sản phẩm mới
            Flasher::addSuccess('Sản phẩm đã được thêm thành công!'); // Hiển thị thông báo thành công
            return redirect()->route('products.index'); // Chuyển hướng về danh sách sản phẩm
        } catch (ValidationException $e) {
            // Xử lý lỗi xác thực
            foreach ($e->errors() as $error) {
                Flasher::addError($error[0]); // Thêm thông báo lỗi
            }
            return redirect()->back()->withInput(); // Quay lại với dữ liệu đã nhập
        }
    }

    // Hiển thị trang chỉnh sửa sản phẩm
    public function edit($id)
    {
        $product = Product::findOrFail($id); // Tìm sản phẩm theo ID
        return view('products.edit', compact('product')); // Trả về view chỉnh sửa với sản phẩm
    }

    // Xử lý yêu cầu cập nhật sản phẩm
    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id); // Tìm sản phẩm theo ID
            // Xác thực dữ liệu đầu vào
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'quantity' => 'required|integer',
                'price' => 'required|numeric',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ], [
                // Thông báo lỗi cho từng trường
                'name.required' => 'Tên sản phẩm không được bỏ trống',
                'quantity.required' => 'Số lượng không được bỏ trống',
                'price.required' => 'Giá không được bỏ trống',
                'image.image' => 'Ảnh không hợp lệ. Chỉ cho phép định dạng jpeg, png, jpg',
            ]);

            // Kiểm tra xem có file ảnh không
            if ($request->hasFile('image')) {
                // Xóa file ảnh cũ nếu tồn tại
                if (file_exists(public_path($product->image))) {
                    unlink(public_path($product->image)); // Xóa file ảnh cũ
                }
                $image = $request->file('image');
                $filename = time() . "_" . $image->getClientOriginalName(); // Tạo tên file duy nhất
                $imagePath = $image->move(public_path('images/sanpham'), $filename); // Di chuyển file ảnh vào thư mục
                $data['image'] = 'images/sanpham/' . $filename; // Lưu đường dẫn ảnh vào dữ liệu
            }

            $product->update($data); // Cập nhật sản phẩm
            Flasher::addSuccess('Sản phẩm đã được cập nhật thành công!'); // Hiển thị thông báo thành công
            return redirect()->route('products.index'); // Chuyển hướng về danh sách sản phẩm
        } catch (ValidationException $e) {
            // Xử lý lỗi xác thực
            foreach ($e->errors() as $error) {
                Flasher::addError($error[0]); // Thêm thông báo lỗi
            }
            return redirect()->back()->withInput(); // Quay lại với dữ liệu đã nhập
        }
    }

    // Xử lý yêu cầu xóa sản phẩm
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id); // Tìm sản phẩm theo ID
            // Xóa file ảnh nếu tồn tại
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image)); // Xóa file ảnh
            }

            $product->delete(); // Xóa sản phẩm
            Flasher::addSuccess('Sản phẩm đã được xóa thành công!'); // Hiển thị thông báo thành công
            return redirect()->route('products.index'); // Chuyển hướng về danh sách sản phẩm
        } catch (\Exception $e) {
            Flasher::addError('Không tìm thấy sản phẩm để xóa.'); // Hiển thị thông báo lỗi
            return redirect()->route('products.index'); // Chuyển hướng về danh sách sản phẩm
        }
    }

    // Hiển thị danh sách sản phẩm cho trang sản phẩm
    public function showProductList()
    {
        $products = Product::paginate(6); // Phân trang sản phẩm
        $cart = Session::get('cart', []); // Lấy giỏ hàng từ session

        return view('products.product-list', compact('products', 'cart')); // Trả về view với danh sách sản phẩm và giỏ hàng
    }
}
