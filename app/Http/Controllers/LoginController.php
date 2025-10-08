<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class LoginController extends Controller
{
    public function store (Request $request)
    {
        $data = $request ->validate([
            'email' => 'required', 
            'password' => 'required'
            
        ]);
        if ($data) {
            $user = User::where('email', $request->email)->first();
         
            if(!$user || ! Hash::check($request->password, $user->password)){
                return back()->withErrors(['email' => 'User atau Password tidak valid']);

            }else{
                Auth::login($user);
                return redirect('/dashboard');
            }
            
        } else {
           echo "user tidak di temukan";
        }
    }
}
