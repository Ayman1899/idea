<?php

namespace App\Http\Controllers;

use App\Models\User;
use Auth;
use Illuminate\Http\Request as Request;
use Illuminate\Validation\Rule;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        //validate
        $request->validate([
            'name' => ['required', 'string', 'min: 5', 'max: 255'],
            'email' => ['required', 'email', 'max: 255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min: 8', 'max: 255']
        ]);
        //store in db
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password
        ]);
        //Login the user
        Auth::login($user);
        //redirect to home page
        return redirect('/')->with('success', 'Registration Complete!');
    }
}
