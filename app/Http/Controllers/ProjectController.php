<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $q = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $projects = Project::with('client')
            ->withCount('bids')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.addcslashes($q, '\\%_').'%';
                $query->where(function ($w) use ($like) {
                    $w->where('title', 'like', $like)
                      ->orWhere('category', 'like', $like);
                });
            })
            ->latest('id')
            ->get();

        return view('projects.index', compact('projects', 'q'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);

        $request->user()->projects()->create($data);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Proyek berhasil dipasang.');
    }

    public function show(Project $project)
    {
        $project->load(['client', 'rating']);

        $bids = $project->bids()
            ->with(['developer' => fn ($q) => $q->withAvg('ratingsReceived', 'score')->withCount('ratingsReceived')])
            ->orderBy('price')
            ->orderBy('id')
            ->get()
            ->sortByDesc(fn ($bid) => $bid->status === 'accepted' ? 1 : 0)
            ->values();

        $user = auth()->user();
        $hasBid = ($user && $user->role === 'developer')
            ? $bids->contains('developer_id', $user->id)
            : false;

        return view('projects.show', compact('project', 'bids', 'hasBid'));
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
            ->route('dashboard')
            ->with('status', 'Proyek berhasil dihapus.');
    }

    private function validated(Request $request, bool $isNew): array
    {
        $this->clean($request, ['title', 'description', 'category']);

        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:5000'],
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
