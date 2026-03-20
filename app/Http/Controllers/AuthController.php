<?php


namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request){



    // Valider les champs
    $fields = $request->validate([
        'username' => 'required|max:255',
        'email' => 'required|email|max:255',
        'password' => 'required|min:4|confirmed', // le champ password_confirmation doit exister dans le form
    ]);

    // Créer l'utilisateur

   $user=User::create($fields);

   //login
   Auth::login($user);
return redirect()->route('posts.index');



}

public function login(Request $request){
     $fields = $request->validate([
        'email' => 'required|email|max:255',
        'password' => 'required', // le champ password_confirmation doit exister dans le form
    ]);

    //try to log
  if(Auth::attempt($fields, $request->remember)){
    return  redirect()->intended('dashboard');
  }else{
    return back()->withErrors([
        'failed'=>'error'
    ]);
  }

}

public function logout(Request $request){
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/');

}

}