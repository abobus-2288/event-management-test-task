<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function show(User $user)
    {
        $user->load(['events', 'participatingEvents']);
        return view('users.show', compact('user'));
    }
}
