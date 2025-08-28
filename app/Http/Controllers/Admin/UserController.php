<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
		$users = User::orderBy('name')->paginate(20);
		return view('admin.users.index', compact('users'));
    }

    public function create()
    {
		return view('admin.users.create');
    }

    public function store(Request $request)
    {
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'email' => 'required|email|unique:users,email',
			'password' => 'required|string|min:6',
			'role' => ['required', Rule::in(['demandeur','agent','admin'])],
		]);
		User::create([
			'name' => $validated['name'],
			'email' => $validated['email'],
			'password' => $validated['password'],
			'role' => $validated['role'],
		]);
		return redirect()->route('admin.users.index')->with('status', 'User created');
	}

	public function edit(User $user)
    {
		return view('admin.users.edit', compact('user'));
	}

	public function update(Request $request, User $user)
	{
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'email' => ['required','email', Rule::unique('users','email')->ignore($user->id)],
			'password' => 'nullable|string|min:6',
			'role' => ['required', Rule::in(['demandeur','agent','admin'])],
		]);
		$user->name = $validated['name'];
		$user->email = $validated['email'];
		if (!empty($validated['password'])) {
			$user->password = $validated['password'];
		}
		$user->role = $validated['role'];
		$user->save();
		return redirect()->route('admin.users.index')->with('status', 'User updated');
	}

	public function destroy(User $user)
    {
		$user->delete();
		return redirect()->route('admin.users.index')->with('status', 'User deleted');
    }
}
