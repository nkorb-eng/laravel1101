<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function register(Request $request){
        $incomingFields = $request->validate([
            'name' => ['required', 'min:3', 'max:10', Rule::unique('users','name')],
            'email' => ['required', 'email', Rule::unique('users','email')],
            'password' => ['required', 'confirmed', 'min:3', 'max:200']
        ]);
        // Password is automatically hashed by the 'password' => 'hashed' cast on the User model
        $user = User::create($incomingFields);
        auth()->login($user);
        // return redirect('/');
        return redirect('/dashboard');
        //return redirect('/dashboard/?'.$user);

    }
    public function login(Request $request){
        $incomingFields = $request->validate([
            'loginname'=>'required',
            'loginpassword'=>'required'
        ]);
        
        if (auth()->attempt(['name'=> $incomingFields['loginname'], 'password'=> $incomingFields['loginpassword']])) {
            $request->session()->regenerate();
            return redirect('/dashboard');
        }
        
        // Redirect back to the form with an error message if the attempt fails
        return back()->withErrors([
            'loginname' => 'The provided credentials do not match our records.',
        ])->onlyInput('loginname');
    }
    public function logout(){
        auth()->logout();
        return redirect('/');
    }
}
