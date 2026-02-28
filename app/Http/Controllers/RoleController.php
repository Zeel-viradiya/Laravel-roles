<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new middleware('permission:view roles', only: ['index']),
            new middleware('permission:edit roles', only: ['edit']),
            new middleware('permission:create roles', only: ['create']),
            new middleware('permission:delete roles', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::orderBy('name', 'ASC')->paginate(10);
        return view('roles.list', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::orderBy('name', 'ASC')->get();
        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = $request->validate([
            'name' => 'required|unique:roles|min:3',

        ]);

        if ($valid) {
            $role = Role::create(['name' => $request->name]);
            if (!empty($request->permission)) {
                foreach ($request->permission as $name) {
                    $role->givePermissionTo($name);
                }
            };

            return redirect()->route('role.index')->with('success', 'Role added successfully');
        } else {
            return redirect()->route('role.create')->withInput()->withErrors($valid);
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
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $hasPermissions = $role->permissions->pluck('name');
        $permissions = Permission::orderBy('name', 'ASC')->get();
        return view('roles.edit', compact('role', 'hasPermissions', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $id = $request->id;
        $valid = $request->validate([
            'name' => 'required|unique:roles,name,' . $id . ',id|min:3',

        ]);

        if ($valid) {
            $role = Role::findById($request->id);
            $role->name = $request->name;

            if (!empty($request->permission)) {

                $role->syncPermissions($request->permission);
            } else {
                $role->syncPermissions([]);
            }

            $role->save();

            return redirect()->route('role.index')->with('success', 'Role updated successfully');
        } else {
            return redirect()->route('role.edit', $request->id)->withInput()->withErrors($valid);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {


        $role = Role::find($id);

        if ($role == null) {

            session()->flash('error', 'Role not found');

            return response()->json([
                'status' => false,

            ]);
        }
        $role->delete();

        session()->flash('success', 'Role deleted successfully');
        return response()->json([
            'status' => true,

        ]);
    }
}
