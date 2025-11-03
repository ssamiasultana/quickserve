<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'role' => 'required|in:customer,worker',
            'skills' => 'nullable|array',
            'nid_number' => 'nullable|string|max:50',
            'work_shift' => 'nullable|in:day,night,flexible',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['skills'] = isset($validated['skills']) ? implode(',', $validated['skills']) : null;

        User::create($validated);

        return redirect()->route('register')->with('success', 'Registration successful!');
    }
}
