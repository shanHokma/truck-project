<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Models\User; // Ye line lazmi likhni hai upar

class UserController extends Controller
{
    public function index()
    {
        // Pehla user uthayen aur uske trucks bhi sath mangwayen
        $user = User::with('trucks')->first(); 

        // Agar database khali hai to error show ho
        if(!$user) {
            return "Pehle database mein aik user aur truck entry karen.";
        }

        return view('homework', compact('user'));
    }
}