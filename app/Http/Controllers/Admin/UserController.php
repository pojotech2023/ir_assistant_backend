<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'active' => 'users',
            'users' => User::with('subscriptions.plan')->latest()->paginate(15),
        ]);
    }

    public function show(User $user): View
    {
        return view('admin.users.show', [
            'active' => 'users',
            'user' => $user->load('subscriptions.plan', 'favourites.courtCase'),
        ]);
    }
}
