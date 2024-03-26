<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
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
    // protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function credentials(Request $request)
    {
        return $request->only($this->username(), 'password');
    }

    protected function authenticated(Request $request, $user)
    {
        // Check if the user has any roles
        if ($user->roles()->exists()) {
            // Check if the user has the role of 'client'
            if ($user->roles->contains('title', 'user')) {
                // dd("welcome user");
                return redirect()->route('client.test');
            } 
            // Assuming there's also an 'admin' role
            elseif ($user->roles->contains('title', 'admin')) {
                // dd("welcome admin");
                return redirect()->route('admin.dashboard.index');
            }
        }

        // If the user has no roles or the roles are not defined properly, redirect to some default route
        return redirect()->route('error');
    }

    // Override the default redirect route
    protected $redirectTo = '/';
}

  

