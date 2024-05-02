<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UserFormRequest;

class UserController extends Controller
{
    public function list()
    {
        $users = User::where('is_active', true)
            ->simplePaginate(config('database.pagination_size'));

        return view('users.listing', compact('users'));
    }

    // create User
    public function create()
    {
        return view('users.create');
    }

    public function store(CreateUserRequest $request)
    {
        $validatedData = $request->validated();

        $validatedData['password'] = Hash::make($validatedData['password']);

        User::create($validatedData);

        return redirect()->route('users.list')
            ->with('success', 'User created successfully');
    }

    // update User
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $validatedData = $request->validated();

        if ($request->filled('password')) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        } else {
            unset($validatedData['password']);
        }

        $user->fill($validatedData)->save();

        return redirect()->route('users.view', $user->id)
            ->with('success', 'User updated successfully');
    }

    //Update user role
    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->role = $request->input('role');
        $user->save();

        return response()->json(['message' => 'Role updated successfully'], 200);
    }

    public function view(User $user)
    {
        return view('users.view', compact('user'));
    }
}
