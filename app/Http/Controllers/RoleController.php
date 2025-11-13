<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::included()->filter()->sort()->getOrPaginate();
        return response()->json($roles);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type_user' => 'required|string|max:255'
        ]);

        $role = Role::create($request->all());
        return response()->json($role);
    }

    public function show($id)
    {
        $role = Role::included()->findOrFail($id);
        return response()->json($role);
    }

    public function update(Request $request, Role $role)
    {
        $role->update($request->all());
        return response()->json($role);
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return response()->json($role);
    }
}
