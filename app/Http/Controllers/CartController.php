<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class CartController extends Controller
{
    public function addCart(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect()->route('cart.list')->with('error', 'Sản phẩm không tồn tại.');
        }

        $cart = Session::get('cart', []);

        if (!Auth::check()) {
            if (isset($cart[$id])) {
                $cart[$id]['quantity']++;
            } else {
                $cart[$id] = [
                    'quantity' => 1,
                    'price' => $product->price,
                    'image' => $product->image,
                    'name' => $product->name
                ];
            }
            flash('Đã thêm sản phẩm vào giỏ hàng');
            Session::put('cart', $cart);
            return redirect('/');
        } else {
            $cart = Cart::firstOrCreate([
                'user_id' => Auth::id(),
                'status' => 'pending'
            ]);
            $cart->items()->updateOrCreate(
                ['product_id' => $id],
                [
                    'quantity' => DB::raw('quantity + 1'),
                    'price' => $product->price,
                    'image' => $product->image,
                    'name' => $product->name
                ]
            );

            flash('Đã thêm sản phẩm vào giỏ hàng');
        }

        return redirect('/');
    }

    public function index()
    {
        if (Auth::check()) {
            $carts = Cart::where(['user_id' => Auth::id(), 'status' => 'pending'])->first();
            if (!$carts) {
                flash('Không có sản phẩm trong giỏ hàng.');
                return back();
            } else {
                $id = $carts->id;
                $cartItem = DB::table('cart_item as ci')
                    ->join('products as p', 'ci.product_id', '=', 'p.id')
                    ->where('cart_id', $carts->id)
                    ->select('ci.*', 'p.image', 'p.name')->get();

                    if ($cartItem->count() == 0) {
                        return redirect()->route('products.list');
                    }
                    else{
                        return view('cart.cart-form', compact('cartItem', 'id'));
                    }
            }
        } else {
            $cart = Session::get('cart', []);
            if (!$cart) {
                flash('Không có sản phẩm trong giỏ hàng.');
                return back();
            }
            if (empty($cart)) {
                return redirect()->route('products.list');
            }
            return view('cart.cartSession', compact('cart'));
        }
    }


    public function remove($id)
    {
        if (Auth::check()) {
            CartItem::destroy($id);
            flash('Xóa sản phẩm trong giỏ hàng thành công.');
            return back();
        } else {
            $cart = Session::get('cart', []);
            if (isset($cart[$id]) && count($cart) === 1) {
                unset($cart[$id]);
                Session::put('cart', $cart);
                flash('Xóa sản phẩm thành công.');
                return redirect('/');
            }
            elseif (isset($cart[$id]) && count($cart) >1) {
                unset($cart[$id]);
                Session::put('cart', $cart);
                flash('Xóa sản phẩm thành công.');
                return back();
            }
             else {
                flash()->error('Sản phẩm không tồn tại trong giỏ hàng.');
                return redirect('/');
            }
        }
    }
    public function updateCartItem(Request $request, $id)
    {
        $quantity = $request->quantity;

        if ($quantity > 0) {
            if (Auth::check()) {
                CartItem::where('id', $id)->update(['quantity' => $quantity]);
                flash('Cập nhật số lượng sản phẩm thành công.');
            } else {
                $cart = Session::get('cart', []);
                if (isset($cart[$id])) {
                    $cart[$id]['quantity'] = $quantity;
                    Session::put('cart', $cart);
                    flash('Cập nhật số lượng sản phẩm thành công.');
                } else {
                    flash('Sản phẩm không tồn tại trong giỏ hàng.');
                }
            }
        } else {
            flash('Số lượng nhập vào không hợp lệ.');
        }

        return back();
    }

    public function checkout()
{
    if (!Auth::check()) {
        return redirect()->intended('login');
    }

    $cart = Cart::where('user_id', Auth::id())
        ->where('status', 'pending')
        ->first();

    if (!$cart) {
        return redirect()->route('cart.index')->with('error', 'Giỏ hàng không tồn tại hoặc đã hoàn tất.');
    }

    $cartItems = DB::table('cart_item as ci')
        ->join('products as p', 'ci.product_id', '=', 'p.id')
        ->where('ci.cart_id', $cart->id)
        ->select('ci.*', 'p.image', 'p.name')
        ->get();

    return view('cart.checkout', [
        'cartId' => $cart->id,
        'cartItems' => $cartItems
    ]);
}


    public function Cartcomplete(Request $request)
    {

        $cart = Cart::find($request->id);
        if (!$cart) {
            return response()->json(['error' => 'Giỏ hàng không tồn tại'], 404);
        }
        Cart::where('id', $request->id)->update(['status' => 'confirmed', 'address' => $request->address, 'phone' => $request->phone]);

        flash('Đã xác nhận mua hàng thành công.');
        return redirect()->route('products.list');
    }

    public function listOrders()
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $orders = Cart::where('user_id', Auth::id())
        ->get();

    if ($orders->isEmpty()) {
        flash('Đơn hàng bạn trống');
        return redirect('/');
    }

    return view('orders.list', compact('orders'));
}

public function cancelCart(Request $request, $id)
{
    if (Auth::check()) {
        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$cart) {
            flash('Giỏ hàng không tồn tại hoặc không thể hủy.');
            return redirect()->route('cart.index');
        }

        $cart->update(['status' => 'cancelled']);

        flash('Đơn hàng đã được hủy thành công.');
        return redirect()->route('cart.index');
    } else {
        flash('Vui lòng đăng nhập để thực hiện hành động này.');
        return redirect()->route('login');
    }
}

public function orderDetails($id)
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $order = Cart::with('items.product')
        ->where('id', $id)
        ->where('user_id', Auth::id())
        ->first();

    if (!$order) {
        flash('Đơn hàng không tồn tại.');
        return redirect()->route('orders.list');
    }

    return view('orders.details', compact('order'));
}


}
