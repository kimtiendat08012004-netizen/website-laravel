<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
    
    public function login(Request $request){
        if (Auth::attempt(['email' =>$request-> email, 'password' =>$request-> password])) {
            if(Auth::user()->type==='admin' || Auth::user()->type==='mentor'){
                return redirect()->route('carts.index');
            }
            else{
                return redirect('/');
            }
        }
         else{
             return redirect('/');
         }
     }

    protected function authenticated(Request $request, $user)
    {
        $sessionCart = Session::get('cart', []);

        if (!empty($sessionCart)) {
            $cart = Cart::firstOrCreate([
                'user_id' => $user->id,
                'status' => 'pending'
            ]);
            foreach ($sessionCart as $id => $item) {
                $cart->items()->updateOrCreate(
                    ['product_id' => $id],
                    [
                        'quantity' => DB::raw('quantity + ' . $item['quantity']),
                        'price' => $item['price'],
                        'image' => $item['image'],
                        'name' => $item['name']
                    ]
                );
            }
            Session::forget('cart');
            // return view('cart.checkout', ['id' => $cart->id]);
        }
        return redirect('/');
    }
}
