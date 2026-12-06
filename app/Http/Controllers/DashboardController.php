<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        }

        $projects = collect();
        $bids = collect();

        if ($user->role === 'client') {
            $projects = $user->projects()->withCount('bids')->latest('id')->get();
        } else {
            $bids = $user->bids()->with('project.client')->latest('id')->get();
        }

        return view('dashboard', compact('projects', 'bids'));
    }
}
