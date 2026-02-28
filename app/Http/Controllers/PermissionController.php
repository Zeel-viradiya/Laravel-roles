<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class PermissionController extends Controller  implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new middleware('permission:view permissions', only: ['index']),
            new middleware('permission:edit permissions', only: ['edit']),
            new middleware('permission:create permissions', only: ['create']),
            new middleware('permission:delete permissions', only: ['destroy']),
        ];
    }

    // show permission page
    public function index()
    {
        $permissions = Permission::orderBy('created_at', 'DESC')->paginate(20);
        return view('permissions.list', compact('permissions'));
    }


    // create permission page
    public function create()
    {
        return view('permissions.create');
    }


    // store permission page
    public function store(Request $request)
    {
        $valid = $request->validate([
            'name' => 'required|unique:permissions|min:3',

        ]);

        if ($valid) {
            Permission::create(['name' => $request->name]);


            return redirect()->route('permission.index')->with('success', 'Permission added successfully');
        } else {
            return redirect()->route('permission.create')->withInput()->withErrors($valid);
        }
    }


    // edit permission page
    public function edit($id)
    {
        $permission = Permission::findOrFail($id);

        return view('permissions.edit', compact('permission'));
    }


    // update permission page
    public function update(Request $request)
    {
        // $id= $request->id;
        $valid = $request->validate([
            'name' => 'required|min:3|unique:permissions,name,' . $request->id . ',id',

        ]);

        if ($valid) {
            $permission = Permission::findById($request->id);
            $permission->name = $request->name;
            $permission->save();


            return redirect()->route('permission.index')->with('success', 'Permission updated successfully');
        } else {
            return redirect()->route('permission.create')->withInput()->withErrors($valid);
        }
    }


    // delete permission page
    public function destroy(Request $request)
    {
        $id = $request->id;

        $permission = Permission::find($id);

        if ($permission == null) {

            session()->flash('error', 'Permission Not Found');
            return response()->json([
                'status' => false,

            ]);
        }
        $permission->delete();

        session()->flash('success', 'Permission Deleted Successfully');
        return response()->json([
            'status' => true,

        ]);
    }
}
