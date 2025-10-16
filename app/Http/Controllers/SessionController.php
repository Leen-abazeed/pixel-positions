<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
   
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Auth.login');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store()
    {
       $attributes=request()->validate(
        [
          
            'email'=>['required','email'],
            'password'=>['required',Password::min(6)]

        ]);
        if(! Auth::attempt($attributes))
        {
          throw ValidationException::withMessages(
            [
                'email' => 'These credentials do not match our records.'
            ]
            );
        }
        
        request()->session()->regenerate();
        return redirect('/');
    }

      public function destroy()
    {
      Auth::logout();
       return redirect('/');
    }
}
