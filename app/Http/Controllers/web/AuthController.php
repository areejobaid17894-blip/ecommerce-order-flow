<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function dashboard()
    {
        $user = auth()->user();
    
        if ($user->role === 'admin') {
            $stats = [
                'total_users'    => \App\Models\User::count(),
                'total_products' => \App\Models\Product::count(),
                'total_orders'   => \App\Models\Order::count(),
            ];
        } else {
            $stats = [
                // Count orders belonging specifically to this user
                'my_orders' => \App\Models\Order::where('user_id', $user->id)->count(),
                
                // Count items in this user's database cart
                'my_cart_items' => \App\Models\Cart::where('user_id', $user->id)->sum('quantity'),
            ];
        }
    
        return view('auth.dashboard', compact('user', 'stats'));
    }


    public function welcome()
    {    
        return view('welcome');
    }
    

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
