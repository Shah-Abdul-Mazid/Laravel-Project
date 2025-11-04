<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index(){
        return view('Login');        
    }
    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|string',
            'password' => 'required|min:6',
        ]);

        if ($validator->passes()) {
            $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

            $credentials = [
                $loginType => $request->login,
                'password' => $request->password
            ];

           if (Auth::guard('web')->attempt($credentials)) {
            $user = Auth::guard('web')->user();

            if ($user->role !== 'user') {
                Auth::guard('web')->logout();
                return back()->withErrors([
                    'login' => 'Access denied. Only users can log in here.'
                ])->withInput();
            }

            $request->session()->regenerate();
            return redirect()->route('account.dashboard');
        }

        return back()->withErrors([
            'login' => 'Invalid email/username or password.'
        ])->withInput($request->only('login'));
    }
        else {
            return back()->withInput()->withErrors($validator);
        }
    }
    public function register(){
        return view('Register');
    }

    public function processRegister(Request $request){
        
        $validator = Validator::make($request->all(), [
            'username' => 'nullable|string|max:50|unique:users',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->passes()) {
            $user = new User();
            $user->username = $request->username;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->profile_picture = $request->profile_picture;
            $user->address = $request->address;
            $user->city = $request->city;
            $user->country = $request->country;
            $user->phone = $request->phone;
            $user->bio = $request->bio;
            $user->date_of_birth = $request->date_of_birth;
            $user->gender = $request->gender;
            $user->is_verified = true;
            $user->role = 'user';
            $user->password = Hash::make($request->password);
            $user->save();
            return redirect()->route('account.login')->with('success', 'Registration successful. Please login.');
        }
        else {
            return redirect()->route('account.register')->withInput()->withErrors($validator);
        }
    }
    public function logout(){
        Auth::logout();
        return redirect()->route('account.login');
    }
}
