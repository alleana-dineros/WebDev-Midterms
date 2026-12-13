<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function userView(){
        $users = BlogUser::withCount('blogs')->get();
        return view('user', compact('users'));
    }

    public function userSave(Request $request){
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:blog_users,email'],
        ]);

        BlogUser::create($validated);
        
        return redirect()->route('user')->with('success', 'User saved');
    }

    public function destroy($id) {
        $user = BlogUser::findOrFail($id);
        $user->delete();

        return redirect()->route('user')->with('success', "{$user->name} moved to Trash !");
    }
}

