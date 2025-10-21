<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Footer;
use App\Models\Category;
use App\Models\File;
use App\Models\Profil;
use App\Models\ImageProperty;
use App\Models\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function index(){
        return view('login.index', [
            'title' => 'Login',
            'includeHero' => false,
            'profils' => Profil::latest()->get(),
            'footers' => Footer::latest()->get(),
            'categories' => Category::all(),
            'active' => 'login',
            'files' => File::latest()->get(),
            'keys' => Key::latest()->get(),
            'propertiez'  => ImageProperty::where('property', 'Banner')->latest()->get(),
            'properties' => ImageProperty::where('property', 'Logo')->latest()->get(),
            'posts' => Post::where('published', true)->latest()->get()
        ]);
    }

    public function authenticate(Request $request){
        $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required',
            'captcha' => 'required|captcha'
        ]);

        if(Auth::attempt($request->only('email','password'))){
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        } 

        return back()->withErrors([
            'email' => 'Login failed!',
        ]);
    }

    public function reloadCaptcha()
    {
        return response()->json(['captcha'=> captcha_img()]);
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
    
    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'email';
    }
}
