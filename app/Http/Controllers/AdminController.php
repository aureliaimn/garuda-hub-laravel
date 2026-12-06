<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id')->get();
        $projects = Project::with('client')->latest('id')->get();

        return view('admin.index', compact('users', 'projects'));
    }

    public function updateRole(Request $request, User $user)
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun sendiri.');
        }

        $data = $request->validate([
            'role' => ['required', 'in:client,developer,admin'],
        ]);

        $user->update($data);

        return back()->with('status', 'Peran user diubah.');
    }

    public function destroyUser(User $user)
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return back()->with('status', 'User dihapus.');
    }

    public function destroyProject(Project $project)
    {
        $project->delete();

        return back()->with('status', 'Proyek dihapus.');
    }
}
