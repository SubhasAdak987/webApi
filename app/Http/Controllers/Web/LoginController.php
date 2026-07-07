<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function adminLogin(Request $req)
    {
        //if i have separede admin table then i can use this guard for admin login
    //     $req->validate([
    //         'email' => 'required|email',
    //         'password' => 'required|string',
    //     ]);
    //     $email  = $req->input('email');
    // $pass   = $req->input('password');
            
    // $user_check = DB::table('stores')->where('username',$email)->first();

    // if($user_check){
    //     if(Hash::check($pass, $user_check->password)){
    //         $req->session()->put('admin_id', $user_check->id);
    //         return redirect()->route('admin.dashboard');
    //     }else{
    //         return redirect()->back()->withErrors(['error' => 'Password is incorrect']);
    //     }

    //if i have same user table for admin and user then i can use this guard for admin login
        $req->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $req->only('email', 'password');

        // if (auth()->attempt($credentials)) {
        //     // Authentication passed...
        //     if (auth()->user()->role === 'admin') {
        //         return redirect()->route('admin.dashboard');
        //     } else {
        //         // auth()->logout();
        //         return redirect()->back()->withErrors(['error' => 'Access denied. Admins only.']);
        //     }
        // } else {
        //     return redirect()->back()->withErrors(['error' => 'Invalid credentials.']);
        // }

    }

}
