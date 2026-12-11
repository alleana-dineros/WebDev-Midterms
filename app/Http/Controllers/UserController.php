<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function userView(){
        $users = User::withCount('blogs')->get();
        return view('user', compact('users'));
    }

    public function userSave(Request $request){
        User::create([
            'name' => $request->input('name'), 
            'email' => $request->input('email')
        ]);
        
        return redirect()->route('user')->with('success', 'User saved');
    }
}

