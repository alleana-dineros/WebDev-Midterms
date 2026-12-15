<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\Status;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogUserController extends Controller
{
    public function list(Request $request){

    $statuses = Status::all(); 

    $users = BlogUser::with('status')->withCount('blogs') 

        ->when($request->q, function($query, $q){
            $query->where(function($subQuery) use ($q){
                $subQuery->whereRaw('LOWER(NAME) like ?', ['%' . strtolower($q).'%'])
                ->orWhereRaw('LOWER(email) LIKE ?', ['%'. strtolower($q) .'%']);
            });
        })

        ->when($request->filled('status_id'), function ($query) use ($request){
            if ($request->status_id === 'no_status') {
                $query->whereNull('status_id');
                } else {
                    $query->where('status_id', $request->status_id);
                }        
            })

        ->paginate(10)
        ->withQueryString();

        $statusId = $request->status_id;
        
    return view('user.list', compact('users','statuses', 'statusId'));
    }

    public function create(){
        $user = new BlogUser(); 
        $statuses = Status::all();

        return view('user.create', compact('user', 'statuses'));
    }

    public function save(UserRequest $request){
       BlogUser::create($request->validated()); 

      return redirect()->route('user.list')
        ->with('success', 'User saved!');
    }

    public function edit($id){
        $user = BlogUser::findOrFail($id);
        $statuses = Status::all();

        return view('user.create', compact('user', 'statuses'));
    }

    public function update(UserRequest $request, $id){
        $user = BlogUser::findOrFail($id);
        $user->update($request->validated());

        return redirect()->route('user.list')
            ->with('success', 'User updated!');
    }

    public function delete($id){
        $user = BlogUser::findOrFail($id); 
        $user->delete(); 

        return redirect()->route('user.list')
            ->with('success', 'User moved to trash');
    }

     public function destroy($id) {
        $user = BlogUser::findOrFail($id);
        $user->delete();

        return redirect()->route('user')->with('success', "{$user->name} moved to Trash !");
    }
}

