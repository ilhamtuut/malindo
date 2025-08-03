<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function index(){
       // kita ambil data user lalu simpan pada variable $user
        $user = Auth::user();
        // kondisi jika user nya ada 
        if($user){
            // jika user nya memiliki level admin
            if($user->level =='admin'){
                 // arahkan ke halaman admin ya :P
                return redirect()->intended('admin');
            }
              // jika user nya memiliki level user
            else if($user->level =='user'){
               // arahkan ke halaman user
                return redirect()->intended('user');
            }

        }
        return view('auth.login');
    }

    public function postlogin(Request $request){
        // kita buat validasi pada saat tombol login di klik
        // validas nya username & password wajib di isi 
        $request->validate([
            'username'=>'required',
            'password'=>'required'
        ]);
        // ambil data request username & password saja 
        $credential = $request->only('username','password');

        // cek jika data username dan password valid (sesuai) dengan data
        if(Auth::attempt($credential)){
           // kalau berhasil simpan data user ya di variabel $user
            $user =  Auth::user();
            // cek lagi jika level user admin maka arahkan ke halaman admin
            if($user->level =='admin'){
                return redirect()->intended('admin');

            }
            // tapi jika level user nya user biasa maka arahkan ke halaman user
            else if($user->level =='user'){
                return redirect()->intended('user');
            }
             // jika belum ada role maka ke halaman /
            return redirect()->intended('/');
        }

        return redirect('login')
            ->withInput()
            ->withErrors(['login_gagal'=>'These credentials does not match our records']);

    }

    public function logout(Request $request){
        $request->session()->flush();
        Auth::logout();
        return Redirect('login');
    }
}
