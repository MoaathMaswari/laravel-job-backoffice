<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserEditRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
       /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::query()->latest();

        if($request->input('archived') == true){
            $users->onlyTrashed();
        }

        $users = $users->paginate(10)->onEachSide(1);

        // $jobs->paginate(10)->onEachSide(1);

        return view('user.index', ['users' => $users]);
      }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::query()->findOrFail($id);
        return view('user.show',['user' => $user]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::query()->findOrFail($id);
        return view('user.edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserEditRequest $request, string $id)
    {
        $user = User::query()->findOrFail($id);
        $validated = $request->validated();


        $user->update([
            'password' => $validated['password']

        ]);

        $fromShow = request()->query('fromShow');
        if($fromShow){
            return redirect()->route('users.show',$id)->with(['success' => 'User updated successfully']);
        }
        return redirect()->route('users.index',)->with(['success' => 'User updated successfully']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::query()->findOrFail($id);
        $user->delete();

        return redirect()->route('users.index',)->with(['success' => 'User archived successfully']);

    }
    public function restore(string $id)
    {
        $user = User::query()->withTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('users.index', ['archived' => true])->with(['success' => 'User activated successfully']);

    }
}
