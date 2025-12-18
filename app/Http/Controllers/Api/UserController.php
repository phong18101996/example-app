<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Repositories\UserRepository;

class UserController extends Controller
{
    protected $users;
    public function __construct(UserRepository $repository)
    {
        $this->middleware('auth:sanctum');
        $this->users = $repository;

    }

    public function index()
    {
        return $this->users->all();
    }

    public function show(User $user)
    {
        return $user->load('roles');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'roles' => 'array'
        ]);

        return $this->users->create($data);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'roles' => 'array'
        ]);

        return $this->users->update($user, $data);
    }


    public function destroy(User $user)
    {
        $user->roles()->detach();
        $user->delete();
        return response()->json(['success' => true]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
            'permissions' => $user->getAllPermissions()->pluck('name')->toArray(),
        ]);
    }
}
