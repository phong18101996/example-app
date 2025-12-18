<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Repositories\RoleRepository;

class RolePermissionController extends Controller
{
    protected RoleRepository $roles;

    public function __construct(RoleRepository $roles)
    {
        $this->roles = $roles;
    }

    public function index()
    {
        return response()->json([
            'roles' => $this->roles->getAllWithPermissions(),
            'permissions' => $this->roles->getAllPermissions(),
        ]);
    }

    public function getRoles()
    {
        return response()->json(
            $this->roles->getRolesSimple()
        );
    }

    public function storeRole(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:roles',
            'permissions' => 'array',
        ]);

        return response()->json(
            $this->roles->create($data)
        );
    }

    public function updateRole(Request $request, Role $role)
    {
        $data = $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'permissions' => 'array',
        ]);

        return response()->json(
            $this->roles->update($role, $data)
        );
    }

    public function deleteRole(Role $role)
    {
        $this->roles->delete($role);

        return response()->json([
            'message' => 'Role deleted'
        ]);
    }
}
