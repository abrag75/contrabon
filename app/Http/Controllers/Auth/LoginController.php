<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\User;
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
    #protected $redirectTo = RouteServiceProvider::HOME;
    protected function redirectTo()
    {
        // return redirect()->route('user.index');
        if (Auth::User()->can('menu_kontrabon_access')) {
            if(Auth::User()->isadmin < 1){
                if(Auth::User()->flag_pimpinan == 1){
                    return route('kontrabon.acc');
                }else{
                    return route('kontrabon.index');
                }
            }else{
                return route('kontrabon.dasboard');
            }
        }else{
            return redirect()->route('tagihan.index');
        }
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('login');
    }

    public function username()
    {
        return 'nik';
    }

    protected function authenticated(Request $request, $user)
    {
        // dd(User::with('divisi')->where('id',Auth::User()->id)->get());
    }

    public function logout(Request $request)
    {
        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
        // return $this->loggedOut($request) ?: redirect('/');
    }
}
