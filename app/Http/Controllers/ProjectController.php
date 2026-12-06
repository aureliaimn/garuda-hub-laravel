<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('client')->withCount('bids')->latest()->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);

        $project = $request->user()->projects()->create($data);

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Proyek berhasil dibuat.');
    }

    public function show(Project $project)
    {
        $project->load('client')->loadCount('bids');

        $user = auth()->user();
        $bids = collect();
        $myBid = null;

        if ($user) {
            if ((int) $user->id === (int) $project->client_id) {
                $bids = $project->bids()->with('developer')->orderBy('price')->get();
            } elseif ($user->role === 'developer') {
                $myBid = $project->bids()->where('developer_id', $user->id)->first();
            }
        }

        return view('projects.show', compact('project', 'bids', 'myBid'));
    }

    public function edit(Project $project)
    {
        $this->authorizeOwner($project);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeOwner($project);

        $project->update($this->validated($request, false));

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $this->authorizeOwner($project);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('status', 'Proyek berhasil dihapus.');
    }

    private function validated(Request $request, bool $isNew): array
    {
        $this->clean($request, ['title', 'description', 'category']);

        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:50'],
            'budget_min' => ['required', 'integer', 'min:0'],
            'budget_max' => ['required', 'integer', 'gte:budget_min'],
            'deadline' => $isNew
                ? ['required', 'date', 'after_or_equal:today']
                : ['required', 'date'],
        ]);
    }

    private function authorizeOwner(Project $project): void
    {
        abort_unless((int) $project->client_id === (int) auth()->id(), 403, 'Ini bukan proyek kamu.');
    }
}