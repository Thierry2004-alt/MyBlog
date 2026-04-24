<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('User', compact('users'));
    }

    /**
     * Show the specified resource.
     */
    public function show(User $user)
    {
        $user->load(['posts', 'likes', 'comments']);
        return view('users.show', compact('user'));
    }
}
