<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {

        return view("register");
        
    }

    public function create(Request $request , User $user)
    {
        
        
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
            'department' => 'required|string|max:255',
            'pf_no' => 'required|string|max:255',
        ]
    );
       
        

        // Create a new user
        $user->create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'department' => $request->department,
            'pf_no' => $request->pf_no,
        ]);
        
        //dd('done');
        //return redirect()->back();

        // Log the user in automatically after registration
        auth()->login($user);

        //Redirect to a secure page
        return redirect()->route('books')->with('success','Succesfully logged in');
        
        
    }

   
}
