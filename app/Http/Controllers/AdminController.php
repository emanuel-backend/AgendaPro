<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
    public function index(): View
    {
        $users = User::where('id', '!=', auth()->id())->get();

        return view('admin.users', compact('users'));
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        $user->active = ! $user->active;
        $user->save();

        return redirect()->back()->with('update', 'Status do usuário atualizado!');
    }
}
