<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Project $project)
    {
        abort_unless((int) $project->client_id === (int) $request->user()->id, 403, 'Ini bukan proyek kamu.');
        abort_unless($project->status === 'closed', 403, 'Proyek belum ditutup.');

        $winner = $project->bids()->where('status', 'accepted')->first();
        abort_unless($winner, 403, 'Proyek ini belum punya pemenang.');

        if ($project->rating()->exists()) {
            return back()->withErrors(['score' => 'Proyek ini sudah diberi rating.']);
        }

        $this->clean($request, ['comment']);

        $data = $request->validate([
            'score' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        $project->rating()->create($data + [
            'client_id' => $request->user()->id,
            'developer_id' => $winner->developer_id,
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Rating berhasil dikirim.');
    }
}