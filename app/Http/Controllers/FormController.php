<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    function index(){
        return view('index');
    }

    public function userData(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'course' => 'required|string|max:255',
        ]);

        // dd($request->all());

        return redirect()->back()->with('success', 'User data submitted successfully!');


    //     $name = $request->input('name');
    //     $email = $request->input('email');
    //     $password = $request->input('password');

    //     // Process the data as needed (e.g., save to database, send email, etc.)

    //     // For demonstration, we'll just return a success message
    //     return back()->with('success', 'User data submitted successfully!');
    }
}
