<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new middleware('permission:view users', only: ['index']),
            new middleware('permission:edit users', only: ['edit']),
            // new middleware('permission:create users', only: ['create']),
            // new middleware('permission:delete users', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('users.list', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::orderBy('name', 'ASC')->get();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $valid = Validator::make($request->all(), [

            'name' => 'required|unique:users,name|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5|same:confirm_password',
            'confirm_password' => 'required'
        ]);

        //     $valid = $request->validate([
        //     'name' => 'required|unique:users,name,' . $id . ',id|min:3',
        //     'email' => 'required|email|unique:users,email,' . $id . ',id'

        // ]);

        if ($valid->fails()) {
            return redirect()->route('users.create')->withInput()->withErrors($valid);
        } else {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            if (!empty($request->role)) {

                $user->syncRoles($request->role);
            } else {
                $user->syncRoles([]);
            }
            $user->save();

            return redirect()->route('users.index')->with('success', 'User created successfully');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $user = User::findOrFail($id);
        $roles = Role::orderBy('name', 'ASC')->get();

        $hasRoles = $user->roles->pluck('id');
        // dd($hasRoles);
        return view('users.edit', compact('user', 'roles', 'hasRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $id = $request->id;
        $valid = Validator::make($request->all(), [

            'name' => 'required|unique:users,name,' . $id . ',id|min:3',
            'email' => 'required|email|unique:users,email,' . $id . ',id'
        ]);

        //     $valid = $request->validate([
        //     'name' => 'required|unique:users,name,' . $id . ',id|min:3',
        //     'email' => 'required|email|unique:users,email,' . $id . ',id'

        // ]);

        if ($valid->fails()) {
            return redirect()->route('users.edit', $request->id)->withInput()->withErrors($valid);
        } else {
            $user = User::findOrFail($request->id);
            $user->name = $request->name;
            $user->email = $request->email;
            if (!empty($request->role)) {

                $user->syncRoles($request->role);
            } else {
                $user->syncRoles([]);
            }
            $user->save();

            return redirect()->route('users.index')->with('success', 'User updated successfully');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $user = User::find($request->id);

        if ($user == null) {

            session()->flash('error', 'User not found');

            return response()->json([
                'status' => false,
            ]);
        }

        $user->delete();

        session()->flash('success', 'User deleted successfully');

        return response()->json([
            'status' => true,
        ]);
    }
}
