<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('department')->whereIn('role', ['hod', 'lecturer']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $staff = $query->orderBy('role')->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('admin.staff', compact('staff', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'role'          => 'required|in:hod,lecturer',
            'department_id' => 'required|exists:departments,id',
        ]);

        User::create([
            'name'          => $validated['name'],
            'email'         => $validated['email'],
            'password'      => Hash::make($validated['password']),
            'role'          => $validated['role'],
            'department_id' => $validated['department_id'],
        ]);

        return back()->with('success', 'Staff member created successfully.');
    }

    public function update(Request $request, User $user)
    {
        if (!in_array($user->role, ['hod', 'lecturer'])) {
            abort(403);
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'          => 'required|in:hod,lecturer',
            'department_id' => 'required|exists:departments,id',
            'password'      => 'nullable|min:6',
        ]);

        $user->name          = $validated['name'];
        $user->email         = $validated['email'];
        $user->role          = $validated['role'];
        $user->department_id = $validated['department_id'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json(['success' => true, 'message' => 'Staff member updated successfully.']);
    }

    public function destroy(User $user)
    {
        if (!in_array($user->role, ['hod', 'lecturer'])) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff member deleted successfully.');
    }
}
